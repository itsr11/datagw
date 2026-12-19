<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EnvelopeController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\RecipientAccessController;
use Illuminate\Support\Facades\Route;

// Public Landing & Legal Pages (Zero Third-Party Trackers)
Route::view('/', 'landing.index')->name('home');
Route::view('/legal', 'landing.legal')->name('legal');

// Sender Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Sender Dashboard, Vault & Envelopes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [EnvelopeController::class, 'index'])->name('dashboard');

    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    Route::get('/envelopes/create', [EnvelopeController::class, 'create'])->name('envelopes.create');
    Route::post('/envelopes', [EnvelopeController::class, 'store'])->name('envelopes.store');
    Route::get('/envelopes/{envelope}', [EnvelopeController::class, 'show'])->name('envelopes.show');
    Route::patch('/envelopes/{envelope}/recipient', [EnvelopeController::class, 'updateRecipient'])->name('envelopes.update-recipient');
    Route::post('/envelopes/{envelope}/revoke', [EnvelopeController::class, 'revoke'])->name('envelopes.revoke');
});

// Privacy-by-Design Admin Panel (UU PDP: Aggregate & Account Management Only)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::patch('/users/{user}/unlimited', [AdminController::class, 'toggleUnlimited'])->name('users.unlimited');
    Route::patch('/users/{user}/credits', [AdminController::class, 'updateCredits'])->name('users.credits');
    Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.role');
});

// Recipient Access (WhatsApp Link + Email OTP & Magic Link)
Route::get('/s/{token}', [RecipientAccessController::class, 'show'])->name('recipient.show');
Route::post('/s/{token}/otp', [RecipientAccessController::class, 'requestOtp'])->name('recipient.request-otp');
Route::post('/s/{token}/verify', [RecipientAccessController::class, 'verifyOtp'])->name('recipient.verify-otp');

Route::get('/m/{magicToken}', [RecipientAccessController::class, 'magic'])->name('recipient.magic');
Route::get('/access/{envelope}', [RecipientAccessController::class, 'sessionAccess'])->name('recipient.session');
Route::post('/access/{envelope}/consent', [RecipientAccessController::class, 'submitConsent'])->name('recipient.consent');
Route::get('/access/{envelope}/download/{document}', [RecipientAccessController::class, 'download'])->name('recipient.download');
