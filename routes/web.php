<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ServerStatusController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\VpnUserController;
use App\Http\Controllers\WhatsAppController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Change password
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('change-password');
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    // Customers
    Route::resource('customers', CustomerController::class);

    // Packages
    Route::resource('packages', PackageController::class)->except(['show']);

    // VPN Users
    Route::resource('vpn-users', VpnUserController::class)->except(['edit', 'update']);
    Route::get('vpn-users/{vpnUser}/download-config', [VpnUserController::class, 'downloadConfig'])->name('vpn-users.download-config');
    Route::post('vpn-users/{vpnUser}/suspend', [VpnUserController::class, 'suspend'])->name('vpn-users.suspend');
    Route::post('vpn-users/{vpnUser}/unsuspend', [VpnUserController::class, 'unsuspend'])->name('vpn-users.unsuspend');
    Route::post('vpn-users/{vpnUser}/extend', [VpnUserController::class, 'extend'])->name('vpn-users.extend');

    // Invoices
    Route::resource('invoices', InvoiceController::class)->except(['edit', 'update']);
    Route::post('invoices/{invoice}/mark-paid', [InvoiceController::class, 'markPaid'])->name('invoices.mark-paid');
    Route::post('invoices/{invoice}/mark-unpaid', [InvoiceController::class, 'markUnpaid'])->name('invoices.mark-unpaid');
    Route::post('invoices/{invoice}/cancel', [InvoiceController::class, 'cancel'])->name('invoices.cancel');
    Route::post('invoices/{invoice}/upload-proof', [InvoiceController::class, 'uploadProof'])->name('invoices.upload-proof');

    // WhatsApp
    Route::get('whatsapp/customer/{customer}/reminder/{type}', [WhatsAppController::class, 'sendReminder'])->name('whatsapp.customer-reminder');
    Route::get('whatsapp/invoice/{invoice}/reminder/{type}', [WhatsAppController::class, 'sendInvoiceReminder'])->name('whatsapp.invoice-reminder');

    // Server Status
    Route::get('/server-status', [ServerStatusController::class, 'index'])->name('server-status');

    // Activity Logs
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Backups
    Route::get('/backups', [BackupController::class, 'index'])->name('backups');
    Route::post('/backups', [BackupController::class, 'create'])->name('backups.create');
    Route::get('/backups/{backup}/download', [BackupController::class, 'download'])->name('backups.download');
    Route::delete('/backups/{backup}', [BackupController::class, 'destroy'])->name('backups.destroy');

    // Admin Users (owner only)
    Route::middleware('role:owner')->group(function () {
        Route::resource('admin-users', AdminUserController::class)->except(['show']);
    });
});
