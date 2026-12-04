<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashCategory;
use App\Models\CashTransaction;
use App\Models\FeeRate;
use App\Models\Household;
use App\Models\Invoice;
use App\Services\CashService;
use App\Services\ExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;

class CashController extends Controller
{
    public function __construct(
        protected CashService $cashService,
        protected ExportService $exportService
    ) {}

    public function index(Request $request): View
    {
        $period = $request->query('period', now()->format('Y-m'));
        $categoryId = $request->filled('category_id') ? $request->integer('category_id') : null;
        $type = $request->query('type');

        $summary = $this->cashService->getPeriodSummary($period);
        $ledger = $this->cashService->getLedger($period, $categoryId, $type, false);
        $pendingExpenses = CashTransaction::with(['category', 'creator'])
            ->where('status', CashTransaction::STATUS_PENDING)
            ->orderByDesc('trx_date')
            ->get();
        $categories = CashCategory::where('is_active', true)->orderBy('type')->orderBy('name')->get();
        $threshold = $this->cashService->getExpenseApprovalThreshold();

        return view('admin.cash.index', compact(
            'period',
            'categoryId',
            'type',
            'summary',
            'ledger',
            'pendingExpenses',
            'categories',
            'threshold'
        ));
    }

    public function storeTransaction(Request $request): RedirectResponse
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
            $msg = $trx->status === CashTransaction::STATUS_PENDING
                ? 'Pengeluaran dicatat dan menunggu persetujuan Ketua RT (melebihi batas Rp '.number_format($this->cashService->getExpenseApprovalThreshold(), 0, ',', '.').').'
                : 'Transaksi kas berhasil dicatat.';

            return back()->with('success', $msg);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function approve(Request $request, CashTransaction $transaction): RedirectResponse
    {
        try {
            $this->cashService->approveTransaction($transaction, $request->user());

            return back()->with('success', "Transaksi #{$transaction->id} berhasil disetujui.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, CashTransaction $transaction): RedirectResponse
    {
        try {
            $this->cashService->rejectTransaction($transaction, $request->user(), $request->input('reason'));

            return back()->with('success', "Transaksi #{$transaction->id} ditolak.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reverse(Request $request, CashTransaction $transaction): RedirectResponse
    {
        $request->validate(['reason' => ['required', 'string', 'max:300']]);

        try {
            $this->cashService->reverseTransaction($transaction, $request->user(), $request->string('reason'));

            return back()->with('success', "Transaksi pembalik untuk #{$transaction->id} berhasil dibuat.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function lockPeriod(Request $request): RedirectResponse
    {
        $period = $request->input('period', now()->format('Y-m'));

        try {
            $this->cashService->lockPeriod($period, $request->user());

            return back()->with('success', "Periode {$period} telah dikunci.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function invoices(Request $request): View
    {
        $period = $request->query('period', now()->format('Y-m'));
        $status = $request->query('status');

        $invoices = Invoice::with(['household', 'feeRate.category'])
            ->when($period, fn ($q) => $q->where('period', $period))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy('household_id')
            ->orderBy('id')
            ->get();

        $households = Household::where('is_active', true)->orderBy('block')->orderBy('house_number')->get();
        $arrears = $this->cashService->getArrearsReport();
        $rates = FeeRate::with('category')->orderBy('id')->get();
        $incomeCategories = CashCategory::where('type', CashTransaction::TYPE_INCOME)->where('is_active', true)->get();

        return view('admin.cash.invoices', compact('period', 'status', 'invoices', 'households', 'arrears', 'rates', 'incomeCategories'));
    }

    public function generateInvoices(Request $request): RedirectResponse
    {
        $period = $request->input('period', now()->format('Y-m'));
        $res = $this->cashService->generateMonthlyInvoices($period);

        return back()->with('success', "Periode {$res['period']}: {$res['created']} tagihan baru berhasil dibuat.");
    }

    public function recordPayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'household_id' => ['required', 'exists:households,id'],
            'invoice_id' => ['nullable', 'exists:invoices,id'],
            'amount' => ['required', 'integer', 'min:1000'],
            'trx_date' => ['required', 'date'],
            'method' => ['required', 'in:tunai,transfer'],
            'description' => ['nullable', 'string', 'max:500'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = 'storage/'.$request->file('receipt')->store('receipts', 'public');
        }

        try {
            $res = $this->cashService->recordIuranPayment($validated, $request->user());
            $count = count($res['allocations']);

            return back()->with('success', "Pembayaran dicatat dan dialokasikan ke {$count} tagihan.");
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function storeFeeRate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:cash_categories,id'],
            'amount' => ['required', 'integer', 'min:1000'],
            'occupancy_status' => ['nullable', Rule::in([Household::OCCUPANCY_MENETAP, Household::OCCUPANCY_KONTRAK])],
            'effective_from' => ['required', 'date'],
        ]);

        FeeRate::create($validated + ['is_active' => true]);

        return back()->with('success', 'Tarif iuran baru ditambahkan.');
    }

    public function exportReport(Request $request): Response
    {
        $period = $request->query('period', now()->format('Y-m'));
        $format = $request->query('format', 'xlsx');
        $type = $request->query('type', 'monthly');

        if ($type === 'arrears') {
            $arrears = $this->cashService->getArrearsReport();
            $headers = ['Blok/No', 'Kepala Keluarga', 'Status', 'Periode Tunggakan', 'Total (Rp)'];
            $rows = $arrears->map(fn ($r) => [
                $r['household']->address_label,
                $r['household']->head_name,
                $r['household']->occupancy_status,
                $r['periods']->implode(', '),
                $r['unpaid_total'],
            ])->all();

            return $format === 'pdf'
                ? $this->exportService->downloadPdf("tunggakan-{$period}.pdf", 'Rekap Tunggakan Iuran RT 05', 'Tanggal: '.now()->format('d/m/Y'), $headers, $rows)
                : $this->exportService->downloadXlsx("tunggakan-{$period}.xlsx", 'Tunggakan', $headers, $rows);
        }

        $summary = $this->cashService->getPeriodSummary($period);
        $ledger = $this->cashService->getLedger($period);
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

