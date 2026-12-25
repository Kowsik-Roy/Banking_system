<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AdminSupportController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Admin routes require both authentication and the admin role.
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/deposit/{userId}', [AdminController::class, 'showDepositForm'])->name('admin.deposit.form');
    Route::post('/admin/deposit/{userId}', [AdminController::class, 'deposit'])->name('admin.deposit');
    Route::get('/admin/withdraw/{userId}', [AdminController::class, 'showWithdrawForm'])->name('admin.withdraw.form');
    Route::post('/admin/withdraw/{userId}', [AdminController::class, 'withdraw'])->name('admin.withdraw');
    
    // Admin Support Routes
    Route::get('/admin/support', [AdminSupportController::class, 'index'])->name('admin.support.index');
    Route::get('/admin/support/{conversation}', [AdminSupportController::class, 'show'])->name('admin.support.show');
    Route::post('/admin/support/{conversation}/messages', [AdminSupportController::class, 'sendMessage'])->name('admin.support.send-message');
    Route::put('/admin/support/{conversation}/close', [AdminSupportController::class, 'closeConversation'])->name('admin.support.close');
    Route::get('/admin/support/{conversation}/messages', [AdminSupportController::class, 'getMessages'])->name('admin.support.messages');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/pin', [ProfileController::class, 'updatePin'])->name('profile.update-pin');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth','verified'])->group(function () {
    Route::get('/transfer', [TransferController::class, 'showForm'])->name('transfer.create');
    Route::post('/transfer', [TransferController::class, 'transfer'])->name('transfer.store');
    Route::post('/transfer/init', [TransferController::class, 'init'])->name('transfer.init');
    
    // Transaction History Routes
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/download', [TransactionController::class, 'download'])->name('transactions.download');
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');
});

// Support Chat Routes - Only require authentication, not verification
Route::middleware(['auth'])->group(function () {
    Route::get('/support', [ConversationController::class, 'index'])->name('conversations.index');
    Route::post('/support', [ConversationController::class, 'store'])->name('conversations.store');
    Route::get('/support/{conversation}', [ConversationController::class, 'show'])->name('conversations.show');
    Route::put('/support/{conversation}/close', [ConversationController::class, 'close'])->name('conversations.close');
    Route::get('/support/{conversation}/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/support/{conversation}/messages', [MessageController::class, 'store'])->name('messages.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/set-pin', [UserController::class, 'showPinForm'])->name('user.setPin');
    Route::post('/save-pin', [UserController::class, 'savePin'])->name('user.savePin');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/verify-email', [EmailVerificationController::class, 'showForm'])->name('verify.email.form');
    Route::post('/verify-email', [EmailVerificationController::class, 'verifycode'])->name('verify.email.code');
});

require __DIR__.'/auth.php';
