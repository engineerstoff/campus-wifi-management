<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Portal\AuthController;
use App\Http\Controllers\Portal\DashboardController;
use App\Http\Controllers\Portal\UsageController;
use App\Http\Controllers\Portal\BillingController;
use App\Http\Controllers\Portal\DeviceController;

Route::get('/', function () {
    return redirect('/admin');
});

Route::prefix('portal')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('portal.login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('logout', [AuthController::class, 'logout'])->name('portal.logout');

    Route::middleware('portal.auth')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('portal.dashboard');
        Route::get('usage', [UsageController::class, 'index'])->name('portal.usage');
        Route::get('usage/{radAcctId}', [UsageController::class, 'sessionDetail'])->name('portal.session');
        Route::get('billing', [BillingController::class, 'index'])->name('portal.billing');
        Route::post('billing/pay', [BillingController::class, 'payInvoice'])->name('portal.billing.pay');
        Route::get('receipts', [BillingController::class, 'receipts'])->name('portal.receipts');
        Route::get('devices', [DeviceController::class, 'index'])->name('portal.devices');
        Route::post('devices', [DeviceController::class, 'store']);
        Route::delete('devices/{id}', [DeviceController::class, 'destroy']);
    });
});

Route::get('admin/bulk-import/download-sample', function () {
    $headers = ['student_id', 'first_name', 'last_name', 'email', 'phone', 'username', 'password', 'department_code', 'batch_year', 'program', 'account_type'];
    $sample = [['2024001', 'John', 'Doe', 'john@univ.edu', '0555111222', 'john.doe', 'pass123', 'CSE', '2024', 'Computer Science', 'student']];

    $csv = implode(',', $headers) . "\n";
    foreach ($sample as $row) {
        $csv .= implode(',', $row) . "\n";
    }

    return response()->streamDownload(function () use ($csv) {
        echo $csv;
    }, 'student_import_sample.csv');
})->middleware(['web', 'auth'])->name('sample.csv.download');
