<?php

use App\Http\Controllers\Api\AdminCmsApiController;
use App\Http\Controllers\Api\AdminUserApiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CashApiController;
use App\Http\Controllers\Api\DocumentApiController;
use App\Http\Controllers\Api\PublicContentController;
use Illuminate\Support\Facades\Route;

// Public Authentication
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

// Public Content APIs
Route::get('/programs', [PublicContentController::class, 'programs']);
Route::get('/programs/{slug}', [PublicContentController::class, 'showProgram']);
Route::get('/gallery', [PublicContentController::class, 'gallery']);
Route::get('/datasets/{slug}', [PublicContentController::class, 'dataset']);
Route::post('/contact', [PublicContentController::class, 'storeContact'])->middleware('throttle:public-form');
Route::post('/surveys/{id}/responses', [PublicContentController::class, 'storeSurveyResponse'])->middleware('throttle:public-form');

// Public Cash Transparency APIs (no household-level details)
Route::get('/cash/summary', [CashApiController::class, 'publicSummary']);
Route::get('/cash/transactions', [CashApiController::class, 'publicTransactions']);

// Public Citizen Document APIs
Route::get('/documents', [DocumentApiController::class, 'index']);
Route::get('/documents/{id}/download', [DocumentApiController::class, 'download']);

// Protected Admin & Committee APIs (Sanctum token or authenticated web session)
Route::middleware(['auth.api'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // CMS Management (Admin, Ketua RT, Super Admin)
    Route::prefix('admin')->middleware('role:super_admin,admin,ketua_rt')->group(function () {
        Route::get('/programs', [AdminCmsApiController::class, 'programsIndex']);
        Route::post('/programs', [AdminCmsApiController::class, 'programsStore']);
        Route::put('/programs/{program}', [AdminCmsApiController::class, 'programsUpdate']);
        Route::delete('/programs/{program}', [AdminCmsApiController::class, 'programsDestroy']);

        Route::get('/gallery', [AdminCmsApiController::class, 'galleryIndex']);
        Route::post('/gallery', [AdminCmsApiController::class, 'galleryStore']);
        Route::put('/gallery/{gallery}', [AdminCmsApiController::class, 'galleryUpdate']);
        Route::delete('/gallery/{gallery}', [AdminCmsApiController::class, 'galleryDestroy']);

        Route::get('/testimonials', [AdminCmsApiController::class, 'testimonialsIndex']);
        Route::post('/testimonials', [AdminCmsApiController::class, 'testimonialsStore']);
        Route::put('/testimonials/{testimonial}', [AdminCmsApiController::class, 'testimonialsUpdate']);
        Route::delete('/testimonials/{testimonial}', [AdminCmsApiController::class, 'testimonialsDestroy']);

        Route::get('/datasets', [AdminCmsApiController::class, 'datasetsIndex']);
        Route::post('/datasets', [AdminCmsApiController::class, 'datasetsStore']);
        Route::put('/datasets/{dataset}', [AdminCmsApiController::class, 'datasetsUpdate']);
        Route::delete('/datasets/{dataset}', [AdminCmsApiController::class, 'datasetsDestroy']);

        Route::get('/settings', [AdminCmsApiController::class, 'settingsIndex']);
        Route::put('/settings', [AdminCmsApiController::class, 'settingsUpdate']);

        Route::get('/messages', [AdminCmsApiController::class, 'messagesIndex']);
        Route::patch('/messages/{message}', [AdminCmsApiController::class, 'messagesUpdate']);
        Route::delete('/messages/{message}', [AdminCmsApiController::class, 'messagesDestroy']);
    });

    // Document Services Management (All Pengurus)
    Route::prefix('admin')->middleware('role:super_admin,admin,bendahara,ketua_rt')->group(function () {
        Route::get('/documents', [DocumentApiController::class, 'adminIndex']);
        Route::post('/documents', [DocumentApiController::class, 'adminStore']);
        Route::put('/documents/{document}', [DocumentApiController::class, 'adminUpdate']);
        Route::post('/documents/{document}', [DocumentApiController::class, 'adminUpdate']);
        Route::delete('/documents/{document}', [DocumentApiController::class, 'adminDestroy']);

        Route::get('/document-categories', [DocumentApiController::class, 'categories']);
        Route::post('/document-categories', [DocumentApiController::class, 'storeCategory']);
        Route::put('/document-categories/{documentCategory}', [DocumentApiController::class, 'updateCategory']);
        Route::delete('/document-categories/{documentCategory}', [DocumentApiController::class, 'destroyCategory']);

        Route::get('/reports/{type}', [CashApiController::class, 'report']);
    });

    // Households, Tenancies, Invoices (Bendahara, Ketua RT, Super Admin)
    Route::prefix('admin')->middleware('role:super_admin,bendahara,ketua_rt')->group(function () {
        Route::get('/invoices', [CashApiController::class, 'invoicesIndex']);
        Route::get('/payments', [CashApiController::class, 'paymentsIndex']);
        Route::get('/households/export', [CashApiController::class, 'householdsExport']);
        Route::get('/households', [CashApiController::class, 'householdsIndex']);
        Route::post('/households', [CashApiController::class, 'householdsStore']);
        Route::put('/households/{household}', [CashApiController::class, 'householdsUpdate']);
        Route::delete('/households/{household}', [CashApiController::class, 'householdsDestroy']);

        Route::get('/tenancies', [CashApiController::class, 'tenanciesIndex']);
        Route::post('/tenancies', [CashApiController::class, 'tenanciesStore']);
        Route::put('/tenancies/{tenancy}', [CashApiController::class, 'tenanciesUpdate']);

        Route::post('/periods/{period}/lock', [CashApiController::class, 'lockPeriod']);
    });

    // Cash Entry Operations (Bendahara, Super Admin)
    Route::prefix('admin')->middleware('role:super_admin,bendahara')->group(function () {
        Route::get('/fee-rates', [CashApiController::class, 'feeRatesIndex']);
        Route::post('/fee-rates', [CashApiController::class, 'feeRatesStore']);
        Route::put('/fee-rates/{feeRate}', [CashApiController::class, 'feeRatesUpdate']);
        Route::delete('/fee-rates/{feeRate}', [CashApiController::class, 'feeRatesDestroy']);

        Route::post('/invoices/generate', [CashApiController::class, 'generateInvoices']);
        Route::post('/payments', [CashApiController::class, 'recordPayment']);

        Route::get('/transactions', [CashApiController::class, 'transactionsIndex']);
        Route::post('/transactions', [CashApiController::class, 'transactionsStore']);
        Route::put('/transactions/{transaction}', [CashApiController::class, 'transactionsUpdate']);
        Route::delete('/transactions/{transaction}', [CashApiController::class, 'transactionsDestroy']);
        Route::post('/transactions/{transaction}/reverse', [CashApiController::class, 'reverseTransaction']);
    });

    // Expense Approval (Ketua RT, Super Admin)
    Route::post('/admin/transactions/{transaction}/approve', [CashApiController::class, 'approveTransaction'])
        ->middleware('role:super_admin,ketua_rt');

    // User Management (Super Admin only)
    Route::prefix('admin')->middleware('role:super_admin')->group(function () {
        Route::get('/users', [AdminUserApiController::class, 'index']);
        Route::post('/users', [AdminUserApiController::class, 'store']);
        Route::put('/users/{user}', [AdminUserApiController::class, 'update']);
        Route::delete('/users/{user}', [AdminUserApiController::class, 'destroy']);
    });
});
