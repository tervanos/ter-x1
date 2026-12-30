<?php

use App\Http\Controllers\Auth\FirebaseAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DeployController;
use App\Http\Controllers\StripeCheckoutController;
use App\Http\Controllers\Dashboard\AuditLogController;
use App\Http\Controllers\Dashboard\BatchController;
use App\Http\Controllers\Dashboard\DefectController;
use App\Http\Controllers\Dashboard\EvidenceController;
use App\Http\Controllers\Dashboard\FacilityController;
use App\Http\Controllers\Dashboard\InquiryController;
use App\Http\Controllers\Dashboard\InspectionJobController;
use App\Http\Controllers\Dashboard\OverviewController;
use App\Http\Controllers\Dashboard\ReportController;
use App\Http\Controllers\Dashboard\ReviewController;
use App\Http\Controllers\Dashboard\StationController;
use App\Http\Controllers\Dashboard\UserManagementController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// Public Landing Website
Route::get('/', [LandingController::class, 'home'])->name('home');
Route::get('/platform', [LandingController::class, 'platform'])->name('platform');
Route::get('/technology', [LandingController::class, 'technology'])->name('technology');
Route::get('/ter-x1', [LandingController::class, 'terX1'])->name('ter-x1');
Route::get('/pricing', [LandingController::class, 'pricing'])->name('pricing');
Route::get('/about', [LandingController::class, 'about'])->name('about');
Route::get('/faq', [LandingController::class, 'faq'])->name('faq');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/privacy', [LandingController::class, 'privacy'])->name('privacy');
Route::get('/terms', [LandingController::class, 'terms'])->name('terms');

// Stripe Hosted Checkout
Route::post('/checkout/stripe', [StripeCheckoutController::class, 'checkout'])->name('checkout.stripe');
Route::get('/checkout/success', [StripeCheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [StripeCheckoutController::class, 'cancel'])->name('checkout.cancel');

// Post-deploy webhook endpoint (Option 2: GitHub Actions + curl)
Route::post('/_deploy/run', [DeployController::class, 'run'])->name('deploy.run');

// Authentication
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.attempt');
Route::post('/auth/firebase/google', [FirebaseAuthController::class, 'google'])->name('auth.firebase.google');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated Inspection Management Dashboard
Route::prefix('dashboard')
    ->name('dashboard')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', [OverviewController::class, 'index']);

        // Facilities & Production Lines
        Route::get('/facilities', [FacilityController::class, 'index'])
            ->name('.facilities.index')
            ->middleware('permission:facilities.view');
        Route::post('/facilities', [FacilityController::class, 'store'])
            ->name('.facilities.store')
            ->middleware('permission:facilities.manage');
        Route::put('/facilities/{facility}', [FacilityController::class, 'update'])
            ->name('.facilities.update')
            ->middleware('permission:facilities.manage');
        Route::delete('/facilities/{facility}', [FacilityController::class, 'destroy'])
            ->name('.facilities.destroy')
            ->middleware('permission:facilities.manage');
        Route::post('/facilities/{facility}/lines', [FacilityController::class, 'storeLine'])
            ->name('.lines.store')
            ->middleware('permission:facilities.manage');
        Route::delete('/lines/{line}', [FacilityController::class, 'destroyLine'])
            ->name('.lines.destroy')
            ->middleware('permission:facilities.manage');

        // Inspection Stations
        Route::get('/stations', [StationController::class, 'index'])
            ->name('.stations.index')
            ->middleware('permission:stations.view');
        Route::post('/stations', [StationController::class, 'store'])
            ->name('.stations.store')
            ->middleware('permission:stations.manage');
        Route::put('/stations/{station}', [StationController::class, 'update'])
            ->name('.stations.update')
            ->middleware('permission:stations.manage');
        Route::delete('/stations/{station}', [StationController::class, 'destroy'])
            ->name('.stations.destroy')
            ->middleware('permission:stations.manage');

        // Products & Batches
        Route::get('/batches', [BatchController::class, 'index'])
            ->name('.batches.index')
            ->middleware('permission:batches.view');
        Route::post('/products', [BatchController::class, 'storeProduct'])
            ->name('.products.store')
            ->middleware('permission:batches.manage');
        Route::post('/batches', [BatchController::class, 'storeBatch'])
            ->name('.batches.store')
            ->middleware('permission:batches.manage');
        Route::patch('/batches/{batch}/status', [BatchController::class, 'updateBatchStatus'])
            ->name('.batches.status')
            ->middleware('permission:batches.manage');

        // Inspection Jobs
        Route::get('/jobs', [InspectionJobController::class, 'index'])
            ->name('.jobs.index')
            ->middleware('permission:jobs.view');
        Route::post('/jobs', [InspectionJobController::class, 'store'])
            ->name('.jobs.store')
            ->middleware('permission:jobs.manage');
        Route::get('/jobs/{job}', [InspectionJobController::class, 'show'])
            ->name('.jobs.show')
            ->middleware('permission:jobs.view');
        Route::patch('/jobs/{job}/stage', [InspectionJobController::class, 'updateStage'])
            ->name('.jobs.stage')
            ->middleware('permission:jobs.view');
        Route::delete('/jobs/{job}', [InspectionJobController::class, 'destroy'])
            ->name('.jobs.destroy')
            ->middleware('permission:jobs.manage');

        // Visual Evidence
        Route::get('/evidence', [EvidenceController::class, 'index'])
            ->name('.evidence.index')
            ->middleware('permission:evidence.view');
        Route::post('/evidence', [EvidenceController::class, 'store'])
            ->name('.evidence.store')
            ->middleware('permission:evidence.manage');
        Route::get('/evidence/{asset}/download', [EvidenceController::class, 'download'])
            ->name('.evidence.download')
            ->middleware('permission:evidence.view');
        Route::delete('/evidence/{asset}', [EvidenceController::class, 'destroy'])
            ->name('.evidence.destroy')
            ->middleware('permission:evidence.manage');

        // Defects & Categories
        Route::get('/defects', [DefectController::class, 'index'])
            ->name('.defects.index')
            ->middleware('permission:defects.view');
        Route::post('/defects', [DefectController::class, 'store'])
            ->name('.defects.store')
            ->middleware('permission:defects.manage');
        Route::patch('/defects/{observation}/status', [DefectController::class, 'updateStatus'])
            ->name('.defects.status')
            ->middleware('permission:defects.manage');
        Route::post('/defect-categories', [DefectController::class, 'storeCategory'])
            ->name('.defect-categories.store')
            ->middleware('permission:defects.manage');

        // Quality Reviews & Dispositions + CAPA
        Route::get('/reviews', [ReviewController::class, 'index'])
            ->name('.reviews.index')
            ->middleware('permission:reviews.view');
        Route::post('/jobs/{job}/reviews', [ReviewController::class, 'storeReview'])
            ->name('.reviews.store')
            ->middleware('permission:reviews.manage');
        Route::post('/capas', [ReviewController::class, 'storeCapa'])
            ->name('.capas.store')
            ->middleware('permission:reviews.manage');
        Route::patch('/capas/{capa}/status', [ReviewController::class, 'updateCapaStatus'])
            ->name('.capas.status')
            ->middleware('permission:reviews.manage');

        // Reports & Exports
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('.reports.index')
            ->middleware('permission:reports.view');
        Route::get('/reports/export', [ReportController::class, 'exportCsv'])
            ->name('.reports.export')
            ->middleware('permission:reports.export');

        // Website Inquiries (Admin)
        Route::get('/inquiries', [InquiryController::class, 'index'])
            ->name('.inquiries.index')
            ->middleware('permission:inquiries.manage');
        Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])
            ->name('.inquiries.destroy')
            ->middleware('permission:inquiries.manage');

        // User & RBAC Administration
        Route::get('/users', [UserManagementController::class, 'index'])
            ->name('.users.index')
            ->middleware('permission:users.manage');
        Route::post('/users', [UserManagementController::class, 'store'])
            ->name('.users.store')
            ->middleware('permission:users.manage');
        Route::put('/users/{user}', [UserManagementController::class, 'update'])
            ->name('.users.update')
            ->middleware('permission:users.manage');

        // Audit Logs
        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->name('.audit.index')
            ->middleware('permission:audit.view');
    });
