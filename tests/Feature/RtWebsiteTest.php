<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\CashCategory;
use App\Models\CashTransaction;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Gallery;
use App\Models\Household;
use App\Models\Invoice;
use App\Models\Survey;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RtWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_load_and_switch_languages(): void
    {
        $routes = [
            '/',
            '/halaman/tentang',
            '/halaman/pengelolaan-limbah',
            '/halaman/replikasi',
            '/halaman/sai',
            '/program',
            '/data',
            '/galeri',
            '/kas',
            '/layanan-warga',
            '/survei',
            '/kontak',
            '/sitemap.xml',
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/?lang=en')
            ->assertOk()
            ->assertSee('Green & Sustainable Neighborhood');

        $this->get('/?lang=id')
            ->assertOk()
            ->assertSee('Lingkungan Hijau');
    }

    public function test_contact_form_validation_and_submission(): void
    {
        $this->post('/kontak', ['name' => '', 'email' => 'invalid'])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->post('/kontak', [
            'name' => 'Warga Uji',
            'email' => 'warga@example.com',
            'phone' => '08123456789',
            'message' => 'Mohon info jadwal kerja bakti bulan ini.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'warga@example.com',
            'status' => 'new',
        ]);
    }

    public function test_survey_submission_and_duplicate_prevention(): void
    {
        $survey = Survey::with('questions')->firstOrFail();
        $answers = [];
        foreach ($survey->questions as $q) {
            $answers[$q->id] = $q->type === 'rating' ? '5' : ($q->options[0] ?? 'Bagus sekali');
        }

        $this->postJson("/api/surveys/{$survey->id}/responses", ['answers' => $answers])
            ->assertStatus(201);

        $this->postJson("/api/surveys/{$survey->id}/responses", ['answers' => $answers])
            ->assertStatus(429);
    }

    public function test_api_authentication_and_role_authorization(): void
    {
        // Unauthenticated blocked
        $this->getJson('/api/admin/users')->assertStatus(401);
        $this->getJson('/api/admin/households')->assertStatus(401);

        // Login as Admin (cannot access Super Admin users or Bendahara cash)
        $login = $this->postJson('/api/login', [
            'email' => 'admin@rt05.test',
            'password' => 'password',
        ])->assertOk()->json();

        $adminToken = $login['token'];

        $this->withToken($adminToken)->getJson('/api/admin/users')->assertStatus(403);
        $this->withToken($adminToken)->getJson('/api/admin/households')->assertStatus(403);
        $this->withToken($adminToken)->getJson('/api/admin/programs')->assertOk();

        // Logout revokes token
        $this->withToken($adminToken)->postJson('/api/logout')->assertOk();
        $this->withToken($adminToken)->getJson('/api/admin/programs')->assertStatus(401);
    }

    public function test_cash_excess_payment_allocates_to_next_month_and_approval_workflow(): void
    {
        $bendahara = User::where('email', 'bendahara@rt05.test')->firstOrFail();
        $ketuaRt = User::where('email', 'ketuart@rt05.test')->firstOrFail();

        $bendaharaToken = $bendahara->createToken('test')['plainTextToken'];
        $ketuaToken = $ketuaRt->createToken('test')['plainTextToken'];

        $household = Household::where('block', 'C')->where('house_number', '12')->firstOrFail();
        // Total monthly fee for kontrak = 50.000 + 30.000 + 25.000 = 105.000
        // Pay 210.000 -> should pay current month + next month invoices!
        $res = $this->withToken($bendaharaToken)->postJson('/api/admin/payments', [
            'household_id' => $household->id,
            'amount' => 210000,
            'trx_date' => now()->toDateString(),
            'method' => 'transfer',
        ])->assertStatus(201)->json();

        $this->assertGreaterThan(3, count($res['data']['allocations']));

        $nextPeriod = now()->addMonth()->format('Y-m');
        $this->assertTrue(
            Invoice::where('household_id', $household->id)
                ->where('period', $nextPeriod)
                ->where('status', Invoice::STATUS_PAID)
                ->exists()
        );

        // Large expense (> 500.000) created by Bendahara must be pending & excluded from balance
        $beforeSummary = $this->getJson('/api/cash/summary')->assertOk()->json('data');
        $expenseCategory = CashCategory::where('type', 'expense')->firstOrFail();

        $exp = $this->withToken($bendaharaToken)->postJson('/api/admin/transactions', [
            'type' => 'expense',
            'category_id' => $expenseCategory->id,
            'amount' => 1000000,
            'trx_date' => now()->toDateString(),
            'method' => 'transfer',
            'recipient' => 'Kontraktor Jalan',
            'description' => 'Perbaikan saluran blok C',
        ])->assertStatus(201)->json('data');

        $this->assertSame(CashTransaction::STATUS_PENDING, $exp['status']);
        $duringSummary = $this->getJson('/api/cash/summary')->assertOk()->json('data');
        $this->assertSame($beforeSummary['closing_balance'], $duringSummary['closing_balance']);

        // Bendahara cannot approve; Ketua RT can approve
        $this->withToken($bendaharaToken)->postJson("/api/admin/transactions/{$exp['id']}/approve")->assertStatus(403);
        $this->withToken($ketuaToken)->postJson("/api/admin/transactions/{$exp['id']}/approve")->assertOk();

        $afterSummary = $this->getJson('/api/cash/summary')->assertOk()->json('data');
        $this->assertSame($beforeSummary['closing_balance'] - 1000000, $afterSummary['closing_balance']);

        // Approved transactions cannot be edited or deleted directly
        $this->withToken($bendaharaToken)->putJson("/api/admin/transactions/{$exp['id']}", ['amount' => 1])->assertStatus(403);
        $this->withToken($bendaharaToken)->deleteJson("/api/admin/transactions/{$exp['id']}")->assertStatus(403);

        // Locking period prevents new transactions in that period
        $period = now()->format('Y-m');
        $this->withToken($ketuaToken)->postJson("/api/admin/periods/{$period}/lock")->assertOk();
        $this->withToken($bendaharaToken)->postJson('/api/admin/transactions', [
            'type' => 'expense',
            'category_id' => $expenseCategory->id,
            'amount' => 50000,
            'trx_date' => now()->toDateString(),
            'method' => 'tunai',
            'description' => 'Tes periode terkunci',
        ])->assertStatus(422);
    }

    public function test_public_cash_hides_household_names_and_exports_work(): void
    {
        $publicLedger = $this->getJson('/api/cash/transactions')->assertOk()->json('data');
        foreach ($publicLedger as $row) {
            $this->assertArrayNotHasKey('household_id', $row);
            $this->assertStringNotContainsString('Hendra Wijaya', $row['description']);
        }

        $bendahara = User::where('email', 'bendahara@rt05.test')->firstOrFail();
        $this->actingAs($bendahara);

        $xlsx = $this->get('/admin/kas/export?format=xlsx')->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', $xlsx->headers->get('Content-Type'));

        $pdf = $this->get('/admin/kas/export?format=pdf')->assertOk();
        $this->assertSame('application/pdf', $pdf->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF-1.4', $pdf->getContent());

        // Separate menetap & kontrak lists + occupancy switch logged
        $this->get('/admin/warga/menetap')->assertOk()->assertSee('Hendra Wijaya');
        $this->get('/admin/warga/kontrak')->assertOk()->assertSee('Hampir Habis');

        $household = Household::where('occupancy_status', 'menetap')->firstOrFail();
        $this->post("/admin/warga/{$household->id}/occupancy", [
            'occupancy_status' => 'kontrak',
            'tenant_name' => 'Penyewa Baru',
            'owner_name' => $household->head_name,
            'end_date' => now()->addDays(10)->toDateString(),
        ])->assertRedirect();

        $this->assertDatabaseHas('households', ['id' => $household->id, 'occupancy_status' => 'kontrak']);
        $this->assertTrue(ActivityLog::where('action', 'household.occupancy_changed')->where('subject_id', $household->id)->exists());
    }

    public function test_citizen_document_upload_and_public_download(): void
    {
        Storage::fake('local');

        $admin = User::where('email', 'admin@rt05.test')->firstOrFail();
        $category = DocumentCategory::firstOrFail();

        $this->actingAs($admin)->post('/admin/documents', [
            'category_id' => $category->id,
            'title' => 'Surat Pengantar Uji',
            'description' => 'Deskripsi uji',
            'requirements' => 'Fotokopi KTP',
            'version' => '1.0',
            'is_active' => '1',
            'file' => UploadedFile::fake()->create('pengantar.pdf', 120, 'application/pdf'),
        ])->assertRedirect();

        $doc = Document::where('title', 'Surat Pengantar Uji')->firstOrFail();
        $this->assertSame(0, $doc->download_count);

        auth()->logout();
        $this->get("/layanan-warga/{$doc->id}/unduh")->assertOk();
        $this->assertSame(1, $doc->fresh()->download_count);
    }

    public function test_gallery_multi_photo_upload_shows_cover_on_home_and_all_on_detail(): void
    {
        Storage::fake('public');

        $admin = User::where('email', 'admin@rt05.test')->firstOrFail();

        $this->actingAs($admin)->post('/admin/gallery', [
            'title' => 'Lomba Kebersihan Blok',
            'album' => 'Lingkungan',
            'caption_id' => 'Dokumentasi lomba kebersihan antar blok.',
            'taken_at' => now()->toDateString(),
            'is_featured' => '1',
            'images' => [
                UploadedFile::fake()->image('foto1.jpg'),
                UploadedFile::fake()->image('foto2.jpg'),
                UploadedFile::fake()->image('foto3.jpg'),
            ],
        ])->assertRedirect();

        $gallery = Gallery::where('title', 'Lomba Kebersihan Blok')->with('photos')->firstOrFail();
        $this->assertCount(3, $gallery->photos);
        $this->assertSame($gallery->photos[0]->image_path, $gallery->image_path);

        // Homepage shows cover photo and link to detail, not the extra photos
        $homeResponse = $this->get('/')->assertOk();
        $homeResponse->assertSee($gallery->photos[0]->image_path);
        $homeResponse->assertDontSee($gallery->photos[1]->image_path);
        $homeResponse->assertDontSee($gallery->photos[2]->image_path);
        $homeResponse->assertSee(route('gallery.show', $gallery));

        // Detail page shows all 3 photos
        $detailResponse = $this->get(route('gallery.show', $gallery))->assertOk();
        $detailResponse->assertSee($gallery->photos[0]->image_path);
        $detailResponse->assertSee($gallery->photos[1]->image_path);
        $detailResponse->assertSee($gallery->photos[2]->image_path);

        // Public storage fallback route serves uploaded gallery photos & blocks path traversal
        $this->get('/'.$gallery->photos[0]->image_path)->assertOk();
        $this->get('/storage/../.env')->assertNotFound();
    }
}
