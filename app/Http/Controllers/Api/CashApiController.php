<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CashTransaction;
use App\Models\FeeRate;
use App\Models\Household;
use App\Models\Invoice;
use App\Models\Tenancy;
use App\Services\CashService;
use App\Services\ExportService;
use App\Services\TenancyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;

class CashApiController extends Controller
{
    public function __construct(
        protected CashService $cashService,
        protected TenancyService $tenancyService,
        protected ExportService $exportService
    ) {}

    public function publicSummary(Request $request): JsonResponse
    {
        $period = $request->query('period', now()->format('Y-m'));
        $summary = $this->cashService->getPeriodSummary($period);
        $summary['occupancy_counts'] = [
            'menetap' => Household::where('is_active', true)->where('occupancy_status', Household::OCCUPANCY_MENETAP)->count(),
            'kontrak' => Household::where('is_active', true)->where('occupancy_status', Household::OCCUPANCY_KONTRAK)->count(),
        ];

        return response()->json(['data' => $summary]);
    }

    public function publicTransactions(Request $request): JsonResponse
    {
        $period = $request->query('period');
        $categoryId = $request->filled('category_id') ? $request->integer('category_id') : null;
        $type = $request->query('type');

        $ledger = $this->cashService->getLedger($period, $categoryId, $type, true);

        // Privacy rule KS-10: strip household_id and household-identifying details from public API
        $rows = $ledger['rows']->map(function ($entry) {
            /** @var CashTransaction $trx */
            $trx = $entry['transaction'];

            return [
                'id' => $trx->id,
                'trx_date' => $trx->trx_date->toDateString(),
                'period' => $trx->period,
                'type' => $trx->type,
                'category' => $trx->category?->name,
                'amount' => (int) $trx->amount,
                'method' => $trx->method,
                'description' => $trx->household_id && $trx->category?->is_iuran
                    ? 'Pembayaran '.$trx->category->name
                    : $trx->description,
                'running_balance' => $entry['running_balance'],
            ];
        });

        return response()->json([
            'opening_balance' => $ledger['opening_balance'],
            'closing_balance' => $ledger['closing_balance'],
            'data' => $rows,
        ]);
    }

    public function householdsIndex(Request $request): JsonResponse
    {
        $this->tenancyService->refreshStatuses();

        $query = Household::with('activeTenancy')
            ->when($request->filled('occupancy'), fn ($q) => $q->where('occupancy_status', $request->string('occupancy')))
            ->when($request->filled('block'), fn ($q) => $q->where('block', $request->string('block')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where(fn ($sub) => $sub->where('head_name', 'like', $term)
                    ->orWhere('block', 'like', $term)
                    ->orWhere('house_number', 'like', $term));
            })
            ->orderBy('block')
            ->orderBy('house_number');

        return response()->json(['data' => $query->get()]);
    }

    public function householdsStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'block' => ['required', 'string', 'max:20'],
            'house_number' => ['required', 'string', 'max:20'],
            'head_name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'occupancy_status' => ['required', Rule::in([Household::OCCUPANCY_MENETAP, Household::OCCUPANCY_KONTRAK])],
            'family_members' => ['required', 'integer', 'min:1'],
            'move_in_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'tenant_name' => ['nullable', 'string', 'max:150'],
            'owner_name' => ['nullable', 'string', 'max:150'],
            'owner_phone' => ['nullable', 'string', 'max:30'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
        ]);

        $household = Household::create([
            'block' => strtoupper($validated['block']),
            'house_number' => $validated['house_number'],
            'head_name' => $validated['head_name'],
            'phone' => $validated['phone'] ?? null,
            'occupancy_status' => $validated['occupancy_status'],
            'family_members' => $validated['family_members'],
            'move_in_date' => $validated['move_in_date'] ?? null,
            'is_active' => true,
            'notes' => $validated['notes'] ?? null,
        ]);

        if ($household->occupancy_status === Household::OCCUPANCY_KONTRAK) {
            $this->tenancyService->changeOccupancy($household, Household::OCCUPANCY_KONTRAK, [
                'tenant_name' => $validated['tenant_name'] ?? $validated['head_name'],
                'tenant_phone' => $validated['phone'] ?? null,
                'owner_name' => $validated['owner_name'] ?? '-',
                'owner_phone' => $validated['owner_phone'] ?? null,
                'start_date' => $validated['start_date'] ?? now()->toDateString(),
                'end_date' => $validated['end_date'] ?? null,
            ], $request->user());
        }

        return response()->json(['data' => $household->fresh('activeTenancy')], 201);
    }

    public function householdsUpdate(Request $request, Household $household): JsonResponse
    {
        $validated = $request->validate([
            'block' => ['sometimes', 'string', 'max:20'],
            'house_number' => ['sometimes', 'string', 'max:20'],
            'head_name' => ['sometimes', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'occupancy_status' => ['sometimes', Rule::in([Household::OCCUPANCY_MENETAP, Household::OCCUPANCY_KONTRAK])],
            'family_members' => ['sometimes', 'integer', 'min:1'],
            'move_in_date' => ['nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        $newStatus = $validated['occupancy_status'] ?? $household->occupancy_status;
        unset($validated['occupancy_status']);

        $household->update($validated);
        if ($newStatus !== $household->occupancy_status) {
            $this->tenancyService->changeOccupancy($household, $newStatus, $request->all(), $request->user());
        }

        return response()->json(['data' => $household->fresh('activeTenancy')]);
    }

    public function householdsDestroy(Household $household): JsonResponse
    {
        $household->delete();

        return response()->json(['message' => 'Data rumah dihapus.']);
    }

    public function householdsExport(Request $request): Response
    {
        $this->tenancyService->refreshStatuses();
        $occupancy = $request->query('occupancy');
        $format = $request->query('format', 'xlsx');

        $households = Household::with('activeTenancy')
            ->when($occupancy, fn ($q) => $q->where('occupancy_status', $occupancy))
            ->orderBy('block')
            ->orderBy('house_number')
            ->get();

        if ($occupancy === Household::OCCUPANCY_KONTRAK) {
            $headers = ['Blok/No', 'Penyewa', 'Kontak', 'Pemilik', 'Mulai', 'Berakhir', 'Status Kontrak'];
            $rows = $households->map(fn ($h) => [
                $h->address_label,
                $h->activeTenancy?->tenant_name ?? $h->head_name,
                $h->activeTenancy?->tenant_phone ?? $h->phone ?? '-',
                $h->activeTenancy?->owner_name ?? '-',
                $h->activeTenancy?->start_date?->toDateString() ?? '-',
                $h->activeTenancy?->end_date?->toDateString() ?? '-',
                $h->activeTenancy?->status ?? '-',
            ])->all();
        } else {
            $headers = ['Blok/No', 'Kepala Keluarga', 'Status Hunian', 'Anggota', 'Kontak', 'Mulai Tinggal'];
            $rows = $households->map(fn ($h) => [
                $h->address_label,
                $h->head_name,
                $h->occupancy_status,
                $h->family_members,
                $h->phone ?? '-',
                $h->move_in_date?->toDateString() ?? '-',
            ])->all();
        }

        $name = 'daftar-warga-'.($occupancy ?: 'semua').'-'.now()->format('Ymd');

        return $format === 'pdf'
            ? $this->exportService->downloadPdf("{$name}.pdf", 'Daftar Warga RT 05 Villa Balaraja', 'Status: '.($occupancy ?: 'Semua'), $headers, $rows)
            : $this->exportService->downloadXlsx("{$name}.xlsx", 'Daftar Warga', $headers, $rows);
    }

    public function tenanciesIndex(): JsonResponse
    {
        $this->tenancyService->refreshStatuses();

        return response()->json(['data' => Tenancy::with('household')->orderBy('end_date')->get()]);
    }

    public function tenanciesStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'household_id' => ['required', 'exists:households,id'],
            'tenant_name' => ['required', 'string', 'max:150'],
            'tenant_phone' => ['nullable', 'string', 'max:30'],
            'owner_name' => ['required', 'string', 'max:150'],
            'owner_phone' => ['nullable', 'string', 'max:30'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'notes' => ['nullable', 'string'],
        ]);

        $household = Household::findOrFail($validated['household_id']);
        $this->tenancyService->changeOccupancy($household, Household::OCCUPANCY_KONTRAK, $validated, $request->user());

        return response()->json(['data' => $household->activeTenancy], 201);
    }

    public function tenanciesUpdate(Request $request, Tenancy $tenancy): JsonResponse
    {
        $validated = $request->validate([
            'tenant_name' => ['sometimes', 'string', 'max:150'],
            'tenant_phone' => ['nullable', 'string', 'max:30'],
            'owner_name' => ['sometimes', 'string', 'max:150'],
            'owner_phone' => ['nullable', 'string', 'max:30'],
            'start_date' => ['sometimes', 'date'],
            'end_date' => ['nullable', 'date'],
            'status' => ['sometimes', Rule::in([Tenancy::STATUS_ACTIVE, Tenancy::STATUS_EXPIRING, Tenancy::STATUS_ENDED])],
            'notes' => ['nullable', 'string'],
        ]);

        $tenancy->update($validated);
        $this->tenancyService->refreshStatuses();

        return response()->json(['data' => $tenancy->fresh()]);
    }

    public function feeRatesIndex(): JsonResponse
    {
        return response()->json(['data' => FeeRate::with('category')->orderBy('id')->get()]);
    }

    public function feeRatesStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:cash_categories,id'],
            'amount' => ['required', 'integer', 'min:1000'],
            'occupancy_status' => ['nullable', Rule::in([Household::OCCUPANCY_MENETAP, Household::OCCUPANCY_KONTRAK])],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $rate = FeeRate::create($validated);

        return response()->json(['data' => $rate->load('category')], 201);
    }

    public function feeRatesUpdate(Request $request, FeeRate $feeRate): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['sometimes', 'integer', 'min:1000'],
            'occupancy_status' => ['nullable', Rule::in([Household::OCCUPANCY_MENETAP, Household::OCCUPANCY_KONTRAK])],
            'effective_from' => ['sometimes', 'date'],
            'effective_to' => ['nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $feeRate->update($validated);

        return response()->json(['data' => $feeRate->load('category')]);
    }

    public function feeRatesDestroy(FeeRate $feeRate): JsonResponse
    {
        if ($feeRate->invoices()->exists()) {
            $feeRate->update(['is_active' => false]);

            return response()->json(['message' => 'Tarif dinonaktifkan karena sudah memiliki tagihan.']);
        }
        $feeRate->delete();

        return response()->json(['message' => 'Tarif dihapus.']);
    }

    public function invoicesIndex(Request $request): JsonResponse
    {
        $invoices = Invoice::with(['household', 'feeRate.category'])
            ->when($request->filled('period'), fn ($q) => $q->where('period', $request->string('period')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('household_id'), fn ($q) => $q->where('household_id', $request->integer('household_id')))
            ->orderByDesc('period')
            ->orderBy('household_id')
            ->get();

        return response()->json(['data' => $invoices]);
    }

    public function paymentsIndex(Request $request): JsonResponse
    {
        $payments = CashTransaction::with(['household', 'category', 'invoice', 'creator'])
            ->where('type', CashTransaction::TYPE_INCOME)
            ->whereNotNull('household_id')
            ->when($request->filled('period'), fn ($q) => $q->where('period', $request->string('period')))
            ->orderByDesc('trx_date')
            ->get();

        return response()->json(['data' => $payments]);
    }

    public function generateInvoices(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'period' => ['nullable', 'regex:/^\d{4}-\d{2}$/'],
        ]);

        $result = $this->cashService->generateMonthlyInvoices($validated['period'] ?? now()->format('Y-m'));

        return response()->json(['message' => 'Tagihan bulanan berhasil dibuat.', 'data' => $result]);
    }

    public function recordPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'household_id' => ['required', 'exists:households,id'],
            'invoice_id' => ['nullable', 'exists:invoices,id'],
            'amount' => ['required', 'integer', 'min:1000'],
            'trx_date' => ['nullable', 'date'],
            'method' => ['required', 'in:tunai,transfer'],
            'description' => ['nullable', 'string', 'max:500'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = 'storage/'.$request->file('receipt')->store('receipts', 'public');
        }

        try {
            $result = $this->cashService->recordIuranPayment($validated, $request->user());

            return response()->json(['message' => 'Pembayaran iuran dicatat.', 'data' => $result], 201);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function transactionsIndex(Request $request): JsonResponse
    {
        $ledger = $this->cashService->getLedger(
            $request->query('period'),
            $request->filled('category_id') ? $request->integer('category_id') : null,
            $request->query('type'),
            false
        );

        return response()->json($ledger);
    }

    public function transactionsStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in([CashTransaction::TYPE_INCOME, CashTransaction::TYPE_EXPENSE])],
            'category_id' => ['required', 'exists:cash_categories,id'],
            'amount' => ['required', 'integer', 'min:1'],
            'trx_date' => ['required', 'date'],
            'method' => ['required', 'in:tunai,transfer'],
            'recipient' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:1000'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = 'storage/'.$request->file('receipt')->store('receipts', 'public');
        }

        try {
            $trx = $this->cashService->recordTransaction($validated, $request->user());

            return response()->json(['data' => $trx->load('category')], 201);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function transactionsUpdate(CashTransaction $transaction): JsonResponse
    {
        return response()->json([
            'message' => 'Transaksi kas tidak boleh diubah langsung. Gunakan endpoint pembalik (reverse) untuk koreksi.',
        ], 403);
    }

    public function transactionsDestroy(CashTransaction $transaction): JsonResponse
    {
        return response()->json([
            'message' => 'Transaksi kas tidak boleh dihapus. Gunakan endpoint pembalik (reverse) untuk koreksi.',
        ], 403);
    }

    public function approveTransaction(Request $request, CashTransaction $transaction): JsonResponse
    {
        try {
            $updated = $this->cashService->approveTransaction($transaction, $request->user());

            return response()->json(['message' => 'Pengeluaran disetujui.', 'data' => $updated]);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function reverseTransaction(Request $request, CashTransaction $transaction): JsonResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:300'],
        ]);

        try {
            $reversal = $this->cashService->reverseTransaction($transaction, $request->user(), $validated['reason']);

            return response()->json(['message' => 'Transaksi pembalik dibuat.', 'data' => $reversal], 201);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function lockPeriod(Request $request, string $period): JsonResponse
    {
        try {
            $locked = $this->cashService->lockPeriod($period, $request->user());

            return response()->json(['message' => "Periode {$period} dikunci.", 'data' => $locked]);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function report(Request $request, string $type): Response
    {
        $period = $request->query('period', now()->format('Y-m'));
        $format = $request->query('format', 'json');

        if ($type === 'arrears') {
            $arrears = $this->cashService->getArrearsReport();
            if ($format === 'json') {
                return response()->json(['data' => $arrears]);
            }

            $headers = ['Blok/No', 'Kepala Keluarga', 'Status', 'Tagihan Belum Lunas', 'Total Tunggakan'];
            $rows = $arrears->map(fn ($r) => [
                $r['household']->address_label,
                $r['household']->head_name,
                $r['household']->occupancy_status,
                $r['periods']->implode(', '),
                $r['unpaid_total'],
            ])->all();

            return $format === 'pdf'
                ? $this->exportService->downloadPdf("tunggakan-{$period}.pdf", 'Rekap Tunggakan Iuran RT 05', 'Dicetak: '.now()->format('d/m/Y'), $headers, $rows)
                : $this->exportService->downloadXlsx("tunggakan-{$period}.xlsx", 'Tunggakan', $headers, $rows);
        }

        $summary = $this->cashService->getPeriodSummary($period);
        $ledger = $this->cashService->getLedger($period);

        if ($format === 'json') {
            return response()->json(['summary' => $summary, 'ledger' => $ledger]);
        }

        $headers = ['Tanggal', 'Jenis', 'Kategori', 'Keterangan', 'Nominal', 'Saldo Berjalan'];
        $rows = $ledger['rows']->map(fn ($entry) => [
            $entry['transaction']->trx_date->toDateString(),
            $entry['transaction']->type === 'income' ? 'Masuk' : 'Keluar',
            $entry['transaction']->category?->name ?? '-',
            $entry['transaction']->description ?? '-',
            (int) $entry['transaction']->amount,
            (int) $entry['running_balance'],
        ])->all();

        $summaryLines = [
            'Saldo Awal: Rp '.number_format($summary['opening_balance'], 0, ',', '.'),
            'Total Pemasukan: Rp '.number_format($summary['total_income'], 0, ',', '.'),
            'Total Pengeluaran: Rp '.number_format($summary['total_expense'], 0, ',', '.'),
            'Saldo Akhir: Rp '.number_format($summary['closing_balance'], 0, ',', '.'),
        ];

        return $format === 'pdf'
            ? $this->exportService->downloadPdf("laporan-kas-{$period}.pdf", "Laporan Kas RT 05 Villa Balaraja ({$period})", 'RW 06 Desa Saga Kec. Balaraja', $headers, $rows, $summaryLines)
            : $this->exportService->downloadXlsx("laporan-kas-{$period}.xlsx", "Kas {$period}", $headers, $rows);
    }
}

