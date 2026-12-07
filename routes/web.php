<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\PublicLeadIntakeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\WhatsAppMessageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/plans', [PlanController::class, 'index'])->name('plans');
Route::get('/inquiry/{business:slug}', [PublicLeadIntakeController::class, 'create'])->name('public.inquiry');
Route::post('/inquiry/{business:slug}', [PublicLeadIntakeController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('public.inquiry.store');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:6,1');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:6,1');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'business'])->prefix('app')->name('app.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/create', [LeadController::class, 'create'])->name('leads.create');
    Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');
    Route::get('/leads/{lead}', [LeadController::class, 'show'])->whereNumber('lead')->name('leads.show');
    Route::patch('/leads/{lead}', [LeadController::class, 'update'])->whereNumber('lead')->name('leads.update');
    Route::post('/leads/{lead}/analyze', [LeadController::class, 'analyze'])->whereNumber('lead')->name('leads.analyze');
    Route::post('/leads/{lead}/follow-ups', [FollowUpController::class, 'store'])->whereNumber('lead')->name('follow-ups.store');
    Route::patch('/leads/{lead}/follow-ups/{followUp}', [FollowUpController::class, 'complete'])
        ->whereNumber(['lead', 'followUp'])
        ->name('follow-ups.complete');
    Route::post('/leads/{lead}/messages', [WhatsAppMessageController::class, 'store'])
        ->whereNumber('lead')
        ->name('messages.store');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/settings/whatsapp', [SettingsController::class, 'whatsapp'])->name('settings.whatsapp');
    Route::put('/settings/whatsapp', [SettingsController::class, 'updateWhatsapp'])->name('settings.whatsapp.update');
});
