<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RenewalRequestController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\Tenant\DashboardController;
use App\Http\Controllers\Tenant\RequestRenewalController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\TenantPasswordResetController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



Route::get('/home', function () {
    return view('app');
})->name('home');

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// Authentication Routes admin
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    });
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('/rooms', RoomController::class);
    Route::resource('/tenants', TenantController::class);
    
    Route::get('/renewal-requests', [RenewalRequestController::class, 'index'])
    ->name('renewal-requests.index');

    // Bulk deletes
    Route::delete('/bulk-delete/rooms', [RoomController::class, 'bulkDelete'])->name('rooms.bulk-delete');
    Route::delete('/bulk-delete/tenants', [TenantController::class, 'bulkDelete'])
    ->name('tenants.bulk-delete');

    // download tenant details as PDF
    Route::get('/tenants/{id}/pdf-download', [TenantController::class, 'pdfDownload'])
    ->name('tenants.pdf-download');
    Route::post('/renewal-requests/{renewalRequest}/update-status', [RenewalRequestController::class, 'updateStatus']);Route::post('/renewal-requests/bulk-update-status', [RenewalRequestController::class, 'bulkUpdateStatus'])
    ->name('renewal-requests.bulk-update-status');
    Route::get('/renewal-requests/ajax', [RenewalRequestController::class, 'ajax'])->name('renewal-requests.ajax');

    // Admin tenant search
    Route::get('/admin/manage-password/search', [TenantPasswordResetController::class, 'searchTenant'])
        ->name('admin.tenants.search');

    // Password reset
    Route::post('/admin/manage-password/reset-password', [TenantPasswordResetController::class, 'resetPassword'])
        ->name('admin.tenants.reset-password');

    Route::get('/admin/manage-password', [TenantPasswordResetController::class, 'index'])
        ->name('admin.password.index');
});


// Authentication Routes tenant
Route::middleware('auth:tenant')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/tenant/dashboard', [DashboardController::class, 'index'])->name('tenant.dashboard');
    Route::get('/tenant/request-renwal/{id}', [RequestRenewalController::class, 'request'])
    ->name('tenant.request');
    Route::post('tenant/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('tenant.logout');


        // Payment Routes
    Route::get('/tenant/pay-rent', [PaymentController::class, 'index'])->name('tenant.pay_rent');
    Route::post('/pay/initialize', [PaymentController::class, 'initialize'])->name('payment.initialize');
    Route::get('/pay/callback', [PaymentController::class, 'callback'])->name('payment.callback');
});

require __DIR__.'/auth.php';
