<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CashTransaction;
use App\Models\ContactMessage;
use App\Models\Document;
use App\Models\Gallery;
use App\Models\Household;
use App\Models\Page;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\SurveyResponse;
use App\Models\Tenancy;
use App\Models\User;
use App\Services\CashService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(protected CashService $cashService) {}

    public function index(): View
    {
        $stats = [
            'new_messages' => ContactMessage::where('status', 'new')->count(),
            'programs' => Program::count(),
            'galleries' => Gallery::count(),
            'survey_responses' => SurveyResponse::count(),
            'documents' => Document::count(),
            'households_menetap' => Household::where('is_active', true)->where('occupancy_status', Household::OCCUPANCY_MENETAP)->count(),
            'households_kontrak' => Household::where('is_active', true)->where('occupancy_status', Household::OCCUPANCY_KONTRAK)->count(),
            'expiring_tenancies' => Tenancy::where('status', Tenancy::STATUS_EXPIRING)->count(),
            'pending_expenses' => CashTransaction::where('status', CashTransaction::STATUS_PENDING)->count(),
        ];

        $cashSummary = $this->cashService->getPeriodSummary(now()->format('Y-m'));
        $pendingExpenses = CashTransaction::with(['category', 'creator'])
            ->where('status', CashTransaction::STATUS_PENDING)
            ->orderByDesc('trx_date')
            ->get();
        $recentLogs = ActivityLog::with('user')->orderByDesc('created_at')->take(10)->get();

        return view('admin.dashboard', compact('stats', 'cashSummary', 'pendingExpenses', 'recentLogs'));
    }

    public function pages(): View
    {
        $pages = Page::orderBy('order')->get();

        return view('admin.pages.index', compact('pages'));
    }

    public function updatePage(Request $request, Page $page): RedirectResponse
    {
        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:200'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'body_id' => ['nullable', 'string'],
            'body_en' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $validated['is_active'] = $request->boolean('is_active');
        $page->update($validated);
        ActivityLog::record('page.updated', $page, ['slug' => $page->slug]);

        return back()->with('success', 'Halaman berhasil diperbarui.');
    }

    public function settings(): View
    {
        $settings = SiteSetting::getAllCached();

        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $keys = [
            'org_name', 'org_area', 'tagline_id', 'tagline_en',
            'hero_title_id', 'hero_title_en', 'hero_subtitle_id', 'hero_subtitle_en',
            'contact_email', 'contact_phone', 'contact_address',
            'google_rating', 'google_reviews_count',
            'bank_name', 'bank_account_number', 'bank_account_holder',
            'donation_note_id', 'donation_note_en', 'expense_approval_threshold',
        ];

        $oldThreshold = SiteSetting::getValue('expense_approval_threshold');
        foreach ($keys as $key) {
            if ($request->has($key)) {
                $val = $key === 'expense_approval_threshold' ? (int) $request->input($key) : $request->input($key);
                SiteSetting::setValue($key, $val);
            }
        }

        ActivityLog::record('settings.updated', null, [
            'old_threshold' => $oldThreshold,
            'new_threshold' => $request->input('expense_approval_threshold'),
        ]);

        return back()->with('success', 'Pengaturan situs berhasil disimpan.');
    }

    public function users(): View
    {
        $users = User::orderBy('id')->get();

        return view('admin.users.index', compact('users'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'is_active' => true,
        ]);

        ActivityLog::record('user.created', $user, ['role' => $user->role]);

        return back()->with('success', 'Pengguna baru ditambahkan.');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];
        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $oldRole = $user->role;
        $user->update($payload);
        ActivityLog::record('user.updated', $user, ['old_role' => $oldRole, 'new_role' => $user->role]);

        return back()->with('success', 'Data pengguna diperbarui.');
    }

    public function logs(): View
    {
        $logs = ActivityLog::with('user')->orderByDesc('created_at')->paginate(30);

        return view('admin.logs', compact('logs'));
    }
}

