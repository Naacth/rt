<?php

use App\Http\Controllers\Admin\CashController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\HouseholdController;
use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\PublicController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Public Website Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/halaman/{slug}', [PublicController::class, 'page'])->name('page');
Route::get('/program', [PublicController::class, 'programs'])->name('programs.index');
Route::get('/program/{slug}', [PublicController::class, 'programDetail'])->name('programs.show');
Route::get('/data', [PublicController::class, 'data'])->name('data.index');
Route::get('/galeri', [PublicController::class, 'gallery'])->name('gallery.index');
Route::get('/galeri/{gallery}', [PublicController::class, 'galleryDetail'])->name('gallery.show');
Route::get('/kas', [PublicController::class, 'cash'])->name('cash.public');
Route::get('/layanan-warga', [PublicController::class, 'documents'])->name('documents.public');
Route::get('/layanan-warga/{id}/unduh', [PublicController::class, 'downloadDocument'])->name('documents.download');
Route::get('/survei', [PublicController::class, 'surveys'])->name('surveys.public');
Route::post('/survei/{id}', [PublicController::class, 'submitSurvey'])->middleware('throttle:public-form')->name('surveys.submit');
Route::get('/kontak', [PublicController::class, 'contact'])->name('contact.index');
Route::post('/kontak', [PublicController::class, 'submitContact'])->middleware('throttle:public-form')->name('contact.store');
Route::get('/sitemap.xml', [PublicController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PublicController::class, 'robotsTxt'])->name('robots');
Route::get('/llms.txt', [PublicController::class, 'llmsTxt'])->name('llms');

// Fallback public storage route (ensures uploaded gallery & receipt files load even if storage symlink is missing on shared hosting)
Route::get('/storage/{path}', function (string $path) {
    $normalized = ltrim(str_replace('\\', '/', $path), '/');

    if ($normalized === '' || str_contains($normalized, '..')) {
        abort(404);
    }

    $disk = Storage::disk('public');
    if (! $disk->exists($normalized)) {
        abort(404);
    }

    return $disk->response($normalized, null, [
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('path', '.*')->name('storage.public');

// Auth Routes
Route::get('/login', [AuthWebController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthWebController::class, 'login'])->middleware('throttle:login')->name('login.post');
Route::post('/logout', [AuthWebController::class, 'logout'])->middleware('auth')->name('logout');

// Admin Panel Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:super_admin,admin,bendahara,ketua_rt'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/logs', [DashboardController::class, 'logs'])->name('logs');

    // Dokumen Layanan Warga (All Pengurus)
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    Route::post('/document-categories', [DocumentController::class, 'storeCategory'])->name('documents.categories.store');

    // CMS (Admin, Ketua RT, Super Admin)
    Route::middleware('role:super_admin,admin,ketua_rt')->group(function () {
        Route::get('/pages', [DashboardController::class, 'pages'])->name('pages.index');
        Route::put('/pages/{page}', [DashboardController::class, 'updatePage'])->name('pages.update');
        Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
        Route::put('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');

        Route::get('/programs', [CmsController::class, 'programs'])->name('programs.index');
        Route::post('/programs', [CmsController::class, 'storeProgram'])->name('programs.store');
        Route::put('/programs/{program}', [CmsController::class, 'updateProgram'])->name('programs.update');
        Route::delete('/programs/{program}', [CmsController::class, 'destroyProgram'])->name('programs.destroy');
        Route::post('/partners', [CmsController::class, 'storePartner'])->name('partners.store');

        Route::get('/gallery', [CmsController::class, 'gallery'])->name('gallery.index');
        Route::post('/gallery', [CmsController::class, 'storeGallery'])->name('gallery.store');
        Route::post('/gallery/{gallery}/photos', [CmsController::class, 'addGalleryPhotos'])->name('gallery.photos.store');
        Route::delete('/gallery/{gallery}/photos/{photo}', [CmsController::class, 'destroyGalleryPhoto'])->name('gallery.photos.destroy');
        Route::delete('/gallery/{gallery}', [CmsController::class, 'destroyGallery'])->name('gallery.destroy');

        Route::get('/testimonials', [CmsController::class, 'testimonials'])->name('testimonials.index');
        Route::post('/testimonials', [CmsController::class, 'storeTestimonial'])->name('testimonials.store');
        Route::post('/testimonials/{testimonial}/toggle', [CmsController::class, 'toggleTestimonial'])->name('testimonials.toggle');
        Route::delete('/testimonials/{testimonial}', [CmsController::class, 'destroyTestimonial'])->name('testimonials.destroy');

        Route::get('/datasets', [CmsController::class, 'datasets'])->name('datasets.index');
        Route::post('/datasets', [CmsController::class, 'storeDataset'])->name('datasets.store');
        Route::post('/datasets/{dataset}/entries', [CmsController::class, 'storeDatasetEntry'])->name('datasets.entries.store');
        Route::post('/datasets/{dataset}/import', [CmsController::class, 'importDatasetCsv'])->name('datasets.import');
        Route::delete('/dataset-entries/{entry}', [CmsController::class, 'destroyDatasetEntry'])->name('datasets.entries.destroy');

        Route::get('/messages', [CmsController::class, 'messages'])->name('messages.index');
        Route::patch('/messages/{message}', [CmsController::class, 'updateMessageStatus'])->name('messages.status');
        Route::delete('/messages/{message}', [CmsController::class, 'destroyMessage'])->name('messages.destroy');
        Route::get('/messages/export', [CmsController::class, 'exportMessages'])->name('messages.export');

        Route::get('/surveys', [CmsController::class, 'surveys'])->name('surveys.index');
        Route::post('/surveys', [CmsController::class, 'storeSurvey'])->name('surveys.store');
        Route::post('/surveys/{survey}/questions', [CmsController::class, 'storeSurveyQuestion'])->name('surveys.questions.store');
        Route::post('/surveys/{survey}/toggle', [CmsController::class, 'toggleSurvey'])->name('surveys.toggle');
        Route::get('/surveys/{survey}/export', [CmsController::class, 'exportSurvey'])->name('surveys.export');
    });

    // Kas RT & Data Rumah (Bendahara, Ketua RT, Super Admin)
    Route::middleware('role:super_admin,bendahara,ketua_rt')->group(function () {
        Route::get('/kas', [CashController::class, 'index'])->name('cash.index');
        Route::get('/kas/tagihan', [CashController::class, 'invoices'])->name('cash.invoices');
        Route::get('/kas/export', [CashController::class, 'exportReport'])->name('cash.export');
        Route::post('/kas/lock', [CashController::class, 'lockPeriod'])->name('cash.lock');

        Route::get('/warga/menetap', [HouseholdController::class, 'menetap'])->name('households.menetap');
        Route::get('/warga/kontrak', [HouseholdController::class, 'kontrak'])->name('households.kontrak');
        Route::get('/warga/export', [HouseholdController::class, 'export'])->name('households.export');
        Route::post('/warga', [HouseholdController::class, 'store'])->name('households.store');
        Route::post('/warga/{household}/occupancy', [HouseholdController::class, 'switchOccupancy'])->name('households.occupancy');
    });

    // Cash Entry Operations (Bendahara, Super Admin)
    Route::middleware('role:super_admin,bendahara')->group(function () {
        Route::post('/kas/transaksi', [CashController::class, 'storeTransaction'])->name('cash.transactions.store');
        Route::post('/kas/transaksi/{transaction}/reverse', [CashController::class, 'reverse'])->name('cash.transactions.reverse');
        Route::post('/kas/tagihan/generate', [CashController::class, 'generateInvoices'])->name('cash.invoices.generate');
        Route::post('/kas/pembayaran', [CashController::class, 'recordPayment'])->name('cash.payments.store');
        Route::post('/kas/tarif', [CashController::class, 'storeFeeRate'])->name('cash.rates.store');
    });

    // Expense Approval (Ketua RT, Super Admin)
    Route::middleware('role:super_admin,ketua_rt')->group(function () {
        Route::post('/kas/transaksi/{transaction}/approve', [CashController::class, 'approve'])->name('cash.transactions.approve');
        Route::post('/kas/transaksi/{transaction}/reject', [CashController::class, 'reject'])->name('cash.transactions.reject');
    });

    // User Management (Super Admin only)
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/users', [DashboardController::class, 'users'])->name('users.index');
        Route::post('/users', [DashboardController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [DashboardController::class, 'updateUser'])->name('users.update');
    });
});
