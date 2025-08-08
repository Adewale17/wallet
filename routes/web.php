<?php

use App\Http\Controllers\PaystackController;
use App\Livewire\LandingPage;
use App\Livewire\User\Dashboard\Index;
use Illuminate\Support\Facades\Route;
use App\Http\Livewire\User\Dashboard;
use App\Livewire\User\ChangePin;
use App\Livewire\User\Dashboard\ChangePassword;
use App\Livewire\User\Dashboard\DepositPage;
use App\Livewire\User\Dashboard\TransactionReceipt;
use App\Livewire\User\Dashboard\Transactions;
use App\Livewire\User\Dashboard\TransferPage;
use App\Livewire\User\Dashboard\TransferSuccessPage;
use App\Livewire\User\TransactionPin;

use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public route
Route::middleware(['guest'])->group(function () {
    Route::get('/', LandingPage::class)->name('home');

});

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::get('/user/transaction-pin', TransactionPin::class)->name('transaction-pin');
    Route::get('/change-pin', ChangePin::class)->name('change-pin');

    Route::get('/dashboard', Index::class)->name('dashboard');
    Route::get('/deposit', DepositPage::class)->name('deposit');
    Route::post('/initiate-deposit', [PaystackController::class, 'initiate'])->name('deposit.initiate');
    Route::get('/verify-paystack/{reference}', [PaystackController::class, 'verify'])->name('deposit.verify');
    Route::get('/transfer', TransferPage::class)->name('transfer');
    Route::get('/transfer/success/{reference}', TransferSuccessPage::class)->name('transfer.success');
    Route::get('/transactions', Transactions::class)->name('transactions');
    Route::get('/transactions/{id}/receipt', TransactionReceipt::class)->name('transaction.receipt');
    Route::get('/change-password', ChangePassword::class)->name('change-password');
    Route::post('/notifications/mark-as-read', function () {
        Auth::user()->unreadNotifications->markAsRead();
        return response()->json(['status' => 'success']);
    })->name('notifications.markAsRead');
    Route::get('logout', function () {
        auth()->logout();
        return redirect('/');
    })->name('logout');

    // Profile page (optional: can be a Livewire component or blade view)
    Route::view('/profile', 'profile')->name('profile');
});

// Auth scaffolding routes (e.g., login, register, forgot password)
require __DIR__ . '/auth.php';
