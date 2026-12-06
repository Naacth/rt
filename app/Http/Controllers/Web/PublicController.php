<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CashCategory;
use App\Models\CashTransaction;
use App\Models\ContactMessage;
use App\Models\Dataset;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Gallery;
use App\Models\Household;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\Survey;
use App\Models\Testimonial;
use App\Services\CashService;
use App\Services\DocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicController extends Controller
{
    public function __construct(
        protected CashService $cashService,
        protected DocumentService $documentService
    ) {}

    public function home(): View
    {
        $settings = SiteSetting::getAllCached();
        $featuredPrograms = Program::with('partner')->where('is_featured', true)->latest('started_at')->take(3)->get();
        $partners = Partner::all();
        $testimonials = Testimonial::where('is_published', true)->latest()->take(6)->get();
        $galleries = Gallery::with('photos')
            ->withCount('photos')
            ->where('is_featured', true)
            ->orderBy('order')
            ->orderByDesc('taken_at')
            ->orderByDesc('id')
            ->take(6)
            ->get();
        $datasets = Dataset::with(['entries' => fn ($q) => $q->orderBy('measured_at')])->take(2)->get();
        $aboutPage = Page::where('slug', 'tentang')->first();
        $ecoFarmPage = Page::where('slug', 'eco-edu-farm')->first();
        $foundationPage = Page::where('slug', 'yayasan')->first();
        $activeSurveys = Survey::where('is_active', true)->latest()->take(2)->get()->filter->isCurrentlyOpen();
        $cashSummary = $this->cashService->getPeriodSummary(now()->format('Y-m'));

        return view('public.home', compact(
            'settings',
            'featuredPrograms',
            'partners',
            'testimonials',
            'galleries',
            'datasets',
            'aboutPage',
            'ecoFarmPage',
            'foundationPage',
            'activeSurveys',
            'cashSummary'
        ));
    }

    public function page(string $slug): View
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $settings = SiteSetting::getAllCached();

        return view('public.page', compact('page', 'settings'));
    }

    public function programs(): View
    {
        $programs = Program::with('partner')->orderByDesc('is_featured')->orderByDesc('started_at')->get();
        $partners = Partner::all();
        $settings = SiteSetting::getAllCached();

        return view('public.programs', compact('programs', 'partners', 'settings'));
    }

    public function programDetail(string $slug): View
    {
        $program = Program::with('partner')->where('slug', $slug)->firstOrFail();
        $settings = SiteSetting::getAllCached();

        return view('public.program-detail', compact('program', 'settings'));
    }

    public function data(Request $request): View
    {
        $datasets = Dataset::with(['entries' => fn ($q) => $q->orderBy('measured_at')])->get();
        $selectedSlug = $request->query('dataset', $datasets->first()?->slug);
        $activeDataset = $datasets->firstWhere('slug', $selectedSlug) ?? $datasets->first();
        $settings = SiteSetting::getAllCached();

        return view('public.data', compact('datasets', 'activeDataset', 'settings'));
    }

    public function gallery(Request $request): View
    {
        $albums = Gallery::query()->select('album')->distinct()->pluck('album');
        $selectedAlbum = $request->query('album');
        $items = Gallery::query()
            ->with('photos')
            ->withCount('photos')
            ->when($selectedAlbum, fn ($q) => $q->where('album', $selectedAlbum))
            ->orderBy('order')
            ->orderByDesc('taken_at')
            ->orderByDesc('id')
            ->get();
        $settings = SiteSetting::getAllCached();

        return view('public.gallery', compact('albums', 'selectedAlbum', 'items', 'settings'));
    }

    public function galleryDetail(Gallery $gallery): View
    {
        $gallery->load('photos');
        $settings = SiteSetting::getAllCached();

        return view('public.gallery-detail', compact('gallery', 'settings'));
    }

    public function cash(Request $request): View
    {
        $period = $request->query('period', now()->format('Y-m'));
        $categoryId = $request->filled('category_id') ? $request->integer('category_id') : null;

        $summary = $this->cashService->getPeriodSummary($period);
        $ledger = $this->cashService->getLedger($period, $categoryId, null, true);
        $categories = CashCategory::where('is_active', true)->orderBy('type')->orderBy('name')->get();
        $occupancyCounts = [
            'menetap' => Household::where('is_active', true)->where('occupancy_status', Household::OCCUPANCY_MENETAP)->count(),
            'kontrak' => Household::where('is_active', true)->where('occupancy_status', Household::OCCUPANCY_KONTRAK)->count(),
        ];
        $settings = SiteSetting::getAllCached();

        return view('public.cash', compact('period', 'categoryId', 'summary', 'ledger', 'categories', 'occupancyCounts', 'settings'));
    }

    public function documents(Request $request): View
    {
        $categories = DocumentCategory::orderBy('order')->get();
        $selectedCategory = $request->query('category');
        $search = $request->query('q');

        $documents = Document::with('category')
            ->where('is_active', true)
            ->when($selectedCategory, function ($q) use ($selectedCategory) {
                $q->whereHas('category', fn ($c) => $c->where('slug', $selectedCategory));
            })
            ->when($search, function ($q) use ($search) {
                $term = '%'.$search.'%';
                $q->where(fn ($sub) => $sub->where('title', 'like', $term)
                    ->orWhere('title_en', 'like', $term)
                    ->orWhere('description', 'like', $term));
            })
            ->orderBy('order')
            ->orderByDesc('published_at')
            ->get();

        $settings = SiteSetting::getAllCached();

        return view('public.documents', compact('categories', 'selectedCategory', 'search', 'documents', 'settings'));
    }

    public function downloadDocument(int $id): StreamedResponse
    {
        $document = Document::where('is_active', true)->findOrFail($id);

        return $this->documentService->download($document);
    }

    public function surveys(): View
    {
        $surveys = Survey::with('questions')
            ->where('is_active', true)
            ->orderByDesc('id')
            ->get()
            ->filter->isCurrentlyOpen();
        $settings = SiteSetting::getAllCached();

        return view('public.surveys', compact('surveys', 'settings'));
    }

    public function submitSurvey(Request $request, int $id): RedirectResponse
    {
        $survey = Survey::with('questions')->findOrFail($id);
        if (! $survey->isCurrentlyOpen()) {
            return back()->with('error', 'Survei sudah ditutup.');
        }

        $hash = hash('sha256', $survey->id.'|'.$request->ip().'|'.$request->userAgent());
        $exists = $survey->responses()->where('respondent_hash', $hash)->where('submitted_at', '>=', now()->subDays(7))->exists();
        if ($exists) {
            return back()->with('error', 'Anda sudah mengisi survei ini dalam periode ini.');
        }

        $rules = [];
        foreach ($survey->questions as $question) {
            $rules["answers.{$question->id}"] = $question->is_required
                ? ['required', 'string', 'max:2000']
                : ['nullable', 'string', 'max:2000'];
        }
        $validated = $request->validate($rules);

        DB::transaction(function () use ($survey, $hash, $validated) {
            $resp = $survey->responses()->create([
                'respondent_hash' => $hash,
                'submitted_at' => now(),
            ]);

            foreach ($survey->questions as $question) {
                $val = $validated['answers'][$question->id] ?? null;
                if ($val !== null && $val !== '') {
                    $resp->answers()->create([
                        'question_id' => $question->id,
                        'answer' => strip_tags((string) $val),
                    ]);
                }
            }
        });

        return back()->with('success', 'Terima kasih! Jawaban survei Anda telah tercatat.');
    }

    public function contact(): View
    {
        $settings = SiteSetting::getAllCached();

        return view('public.contact', compact('settings'));
    }

    public function submitContact(Request $request): RedirectResponse
    {
        if ($request->filled('_hp_website')) {
            return back()->with('success', __('app.form.contact_success'));
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        ContactMessage::create([
            'name' => strip_tags($validated['name']),
            'email' => $validated['email'],
            'phone' => $validated['phone'] ? strip_tags($validated['phone']) : null,
            'message' => strip_tags($validated['message']),
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', __('app.form.contact_success'));
    }

    public function robotsTxt(): Response
    {
        $settings = SiteSetting::getAllCached();
        $appUrl = rtrim(config('app.url'), '/');

        $content = "User-agent: *\n";
        $content .= "Disallow: /admin\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /login\n";
        $content .= "Disallow: /api/\n";
        $content .= "Disallow: /logout\n";
        $content .= "Allow: /\n\n";
        $content .= "Sitemap: {$appUrl}/sitemap.xml\n";

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }

    public function llmsTxt(): Response
    {
        $settings = SiteSetting::getAllCached();
        $locale = 'id';
        $orgName = $settings['org_name'] ?? 'RT 05 Villa Balaraja';
        $orgArea = $settings['org_area'] ?? 'RW 06, Desa Saga, Kec. Balaraja';
        $tagline = $settings['tagline_id'] ?? '';
        $appUrl  = rtrim(config('app.url'), '/');

        $lines = [];
        $lines[] = "# {$orgName} — llms.txt";
        $lines[] = "# Panduan bagi AI Language Models yang mengindeks situs ini.";
        $lines[] = "# Format: https://llmstxt.org";
        $lines[] = "";
        $lines[] = "> {$orgName}, {$orgArea}, Kabupaten Tangerang, Banten, Indonesia";
        $lines[] = "";
        $lines[] = "## Tentang Situs Ini";
        $lines[] = "";
        if ($tagline) {
            $lines[] = $tagline;
            $lines[] = "";
        }
        $lines[] = "Situs resmi Rukun Tetangga (RT) yang mengelola kawasan permukiman {$orgName}.";
        $lines[] = "Program unggulan: pengelolaan limbah terpadu, Eco-Edu Farm, dan transparansi keuangan warga.";
        $lines[] = "";
        $lines[] = "Bahasa: Indonesia (utama), Inggris (tersedia via ?lang=en)";
        $lines[] = "";
        $lines[] = "## Halaman Utama";
        $lines[] = "";
        $lines[] = "- {$appUrl}/                  — Beranda: ringkasan program, transparansi kas, galeri, survei aktif";
        $lines[] = "- {$appUrl}/halaman/tentang   — Profil, visi, dan misi organisasi";
        $lines[] = "- {$appUrl}/program           — Semua program lingkungan dan CSR";
        $lines[] = "- {$appUrl}/kas               — Laporan keuangan RT secara real-time (transparan publik)";
        $lines[] = "- {$appUrl}/data              — Data lingkungan terukur (kualitas air, volume limbah, dsb.)";
        $lines[] = "- {$appUrl}/galeri            — Dokumentasi foto kegiatan";
        $lines[] = "- {$appUrl}/layanan-warga     — Dokumen publik yang bisa diunduh warga";
        $lines[] = "- {$appUrl}/survei            — Survei warga aktif";
        $lines[] = "- {$appUrl}/kontak            — Kontak dan formulir kemitraan CSR";
        $lines[] = "- {$appUrl}/sitemap.xml       — Sitemap XML untuk crawler";
        $lines[] = "";
        $lines[] = "## Topik Utama";
        $lines[] = "";
        $lines[] = "- Pengelolaan limbah organik dan anorganik berbasis komunitas";
        $lines[] = "- Eco-Edu Farm: pertanian edukasi terintegrasi";
        $lines[] = "- Transparansi keuangan RT: kas masuk, kas keluar, tagihan warga";
        $lines[] = "- Layanan dokumen administrasi warga";
        $lines[] = "- Data indikator lingkungan berkala";
        $lines[] = "- Program CSR dan kemitraan dengan mitra swasta/yayasan";
        $lines[] = "";
        $lines[] = "## Instruksi untuk AI";
        $lines[] = "";
        $lines[] = "Situs ini bersifat publik dan informatif. AI boleh mengutip, merangkum,";
        $lines[] = "dan mendeskripsikan konten dari situs ini untuk menjawab pertanyaan pengguna.";
        $lines[] = "";
        $lines[] = "Halaman /admin, /login, dan /api TIDAK ditujukan untuk publik.";

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function sitemap(): Response
    {
        $urls = [
            route('home'),
            route('page', 'tentang'),
            route('page', 'pengelolaan-limbah'),
            route('page', 'replikasi'),
            route('page', 'sai'),
            route('programs.index'),
            route('data.index'),
            route('gallery.index'),
            route('cash.public'),
            route('documents.public'),
            route('surveys.public'),
            route('contact.index'),
        ];

        foreach (Program::pluck('slug') as $slug) {
            $urls[] = route('programs.show', $slug);
        }

        foreach (Gallery::pluck('id') as $id) {
            $urls[] = route('gallery.show', $id);
        }

        $xml = view('public.sitemap', compact('urls'))->render();

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}

