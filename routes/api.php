<?php

use App\Http\Controllers\Api\V1\LoanApplicationController;
use App\Http\Controllers\Api\V1\LoginController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\PaymentScheduleController;
use App\Http\Controllers\Api\V1\UmkmController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');



Route::prefix('/v1')->group(function () {
    Route::post('login', LoginController::class);

    Route::middleware(['jwt.auth',])->group(function () {

        // role umkm dan super-admin
        Route::middleware(['role:umkm,super-admin'])->group(function () {
            Route::get('users', [UserController::class, 'index'])->name('users.index');
            Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');

            Route::resource('umkm', UmkmController::class, [
                'only' => ['index', 'store', 'show', 'update', 'destroy']
            ]);
            Route::resource('loan-applications', LoanApplicationController::class, [
                'only' => ['index', 'store', 'show', 'update', 'destroy']
            ]);
            Route::get('payment-schedules', [PaymentScheduleController::class, 'index'])->name('payments.schedules.show');
            Route::post('payments', [PaymentController::class, 'pay'])->name('payments.pay');
            Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
        });

        // role super-admin, manager
        Route::prefix('manager')->middleware(['role:super-admin,manager'])->group(function () {
            Route::get('loan-applications', [LoanApplicationController::class, 'index'])->name('manager.loan-applications.index');
            Route::get('loan-applications/{loan_application}', [LoanApplicationController::class, 'show'])->name('manager.loan-applications.show');

            // Menyetujui pengajuan pinjaman
            Route::post('loan-applications/{loan_application}/approve', [LoanApplicationController::class, 'approve'])->name('manager.loan-applications.approve');
            // Menolak pengajuan pinjaman
            Route::post('loan-applications/{loan_application}/reject', [LoanApplicationController::class, 'reject'])->name('manager.loan-applications.reject');
        });

        // role super-admin, admin
        Route::prefix('admin')->middleware(['role:super-admin,admin'])->group(function () {
            Route::get('loan-applications', [LoanApplicationController::class, 'index'])->name('admin.loan-applications.index');
            Route::get('loan-applications/{loan_application}', [LoanApplicationController::class, 'show'])->name('admin.loan-applications.show');

            // Mencairkan pinjaman yang sudah disetujui
            Route::post('loan-applications/{loan_application}/disburse', [LoanApplicationController::class, 'disburse'])->name('admin.loan-applications.disburse');

            Route::get('payments', [PaymentController::class, 'index'])->name('admin.payments.index');
            // Menyetujui pembayaran
            Route::patch('payments/{payment}/paid', [PaymentController::class, 'paid'])->name('admin.payments.paid');
            // Menolak pembayaran
            Route::patch('payments/{payment}/failed', [PaymentController::class, 'failed'])->name('admin.payments.failed');
        });
    });
});
