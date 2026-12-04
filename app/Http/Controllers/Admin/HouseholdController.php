<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Household;
use App\Services\ExportService;
use App\Services\TenancyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class HouseholdController extends Controller
{
    public function __construct(
        protected TenancyService $tenancyService,
        protected ExportService $exportService
    ) {}

    public function menetap(Request $request): View
    {
        return $this->renderList($request, Household::OCCUPANCY_MENETAP);
    }

    public function kontrak(Request $request): View
    {
        return $this->renderList($request, Household::OCCUPANCY_KONTRAK);
    }

    protected function renderList(Request $request, string $occupancy): View
    {
        $this->tenancyService->refreshStatuses();

        $block = $request->query('block');
        $search = $request->query('search');

        $blocks = Household::where('occupancy_status', $occupancy)->select('block')->distinct()->orderBy('block')->pluck('block');

        $households = Household::with('activeTenancy')
            ->where('occupancy_status', $occupancy)
            ->when($block, fn ($q) => $q->where('block', $block))
            ->when($search, function ($q) use ($search) {
                $term = '%'.$search.'%';
                $q->where(fn ($sub) => $sub->where('head_name', 'like', $term)
                    ->orWhere('block', 'like', $term)
                    ->orWhere('house_number', 'like', $term)
                    ->orWhereHas('activeTenancy', fn ($t) => $t->where('tenant_name', 'like', $term)->orWhere('owner_name', 'like', $term)));
            })
            ->orderBy('block')
            ->orderBy('house_number')
            ->get();

        return view('admin.households.index', compact('occupancy', 'households', 'blocks', 'block', 'search'));
    }

    public function store(Request $request): RedirectResponse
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
                'tenant_name' => $validated['tenant_name'] ?: $validated['head_name'],
                'tenant_phone' => $validated['phone'] ?? null,
                'owner_name' => $validated['owner_name'] ?: '-',
                'owner_phone' => $validated['owner_phone'] ?? null,
                'start_date' => $validated['start_date'] ?? now()->toDateString(),
                'end_date' => $validated['end_date'] ?? null,
            ], $request->user());
        }

        return back()->with('success', "Data rumah {$household->address_label} berhasil ditambahkan.");
    }

    public function switchOccupancy(Request $request, Household $household): RedirectResponse
    {
        $validated = $request->validate([
            'occupancy_status' => ['required', Rule::in([Household::OCCUPANCY_MENETAP, Household::OCCUPANCY_KONTRAK])],
            'tenant_name' => ['nullable', 'string', 'max:150'],
            'tenant_phone' => ['nullable', 'string', 'max:30'],
            'owner_name' => ['nullable', 'string', 'max:150'],
            'owner_phone' => ['nullable', 'string', 'max:30'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $this->tenancyService->changeOccupancy($household, $validated['occupancy_status'], $validated, $request->user());

        return back()->with('success', "Status hunian {$household->address_label} dipindahkan ke {$validated['occupancy_status']} dan dicatat di log aktivitas.");
    }

    public function export(Request $request): Response
    {
        $this->tenancyService->refreshStatuses();
        $occupancy = $request->query('occupancy', Household::OCCUPANCY_MENETAP);
        $format = $request->query('format', 'xlsx');

        $households = Household::with('activeTenancy')
            ->where('occupancy_status', $occupancy)
            ->orderBy('block')
            ->orderBy('house_number')
            ->get();

        if ($occupancy === Household::OCCUPANCY_KONTRAK) {
            $headers = ['Blok/No', 'Penyewa', 'Kontak Penyewa', 'Pemilik Rumah', 'Kontak Pemilik', 'Mulai', 'Akhir', 'Status'];
            $rows = $households->map(fn ($h) => [
                $h->address_label,
                $h->activeTenancy?->tenant_name ?? $h->head_name,
                $h->activeTenancy?->tenant_phone ?? $h->phone ?? '-',
                $h->activeTenancy?->owner_name ?? '-',
                $h->activeTenancy?->owner_phone ?? '-',
                $h->activeTenancy?->start_date?->toDateString() ?? '-',
                $h->activeTenancy?->end_date?->toDateString() ?? '-',
                $h->activeTenancy?->status ?? '-',
            ])->all();
        } else {
            $headers = ['Blok/No', 'Kepala Keluarga', 'Anggota', 'Kontak', 'Mulai Tinggal'];
            $rows = $households->map(fn ($h) => [
                $h->address_label,
                $h->head_name,
                $h->family_members,
                $h->phone ?? '-',
                $h->move_in_date?->toDateString() ?? '-',
            ])->all();
        }

        $filename = "warga-{$occupancy}-".now()->format('Ymd');

        return $format === 'pdf'
            ? $this->exportService->downloadPdf("{$filename}.pdf", "Daftar Warga {$occupancy} RT 05", 'Villa Balaraja RW 06 Desa Saga', $headers, $rows)
            : $this->exportService->downloadXlsx("{$filename}.xlsx", "Warga {$occupancy}", $headers, $rows);
    }
}

