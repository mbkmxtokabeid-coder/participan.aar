<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController; // [BARU] Jangan lupa import ini
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ParticipantController;
use App\Http\Controllers\Admin\FloorPlanController;
use App\Http\Controllers\Admin\CheckinController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. BAGIAN PUBLIC (Tamu) ---
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::post('/register', [PublicController::class, 'store'])->name('participant.store');
Route::get('/ticket/{qr_code}', [PublicController::class, 'showTicket'])->name('ticket.show');
Route::get('/ticket/download/{qr_code}', [PublicController::class, 'downloadTicketPdf'])->name('ticket.download');


// --- 2. AUTHENTICATION (Login, Logout, & Reset Password) ---
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    // [BARU] Lupa Password (Forgot Password)
    // 1. Tampilkan Form Input Email
    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    // 2. Proses Kirim Link ke Email
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    // 3. Tampilkan Form Reset Password (Link dari Email akan mengarah ke sini)
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    // 4. Proses Update Password Baru
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


// --- 3. BAGIAN ADMIN (Wajib Login) ---
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Statistik
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Manajemen Peserta
    Route::resource('participants', ParticipantController::class)->names('participants');
    
    // Floor Plan
    Route::get('/floor-plan', [FloorPlanController::class, 'index'])->name('floorplan');
    Route::post('/floor-plan/assign', [FloorPlanController::class, 'assignSeat'])->name('floorplan.assign');
    
    // CRUD Meja
    Route::post('/floor-plan/store', [FloorPlanController::class, 'store'])->name('floorplan.store');
    Route::put('/floor-plan/update/{id}', [FloorPlanController::class, 'update'])->name('floorplan.update');
    Route::delete('/floor-plan/delete/{id}', [FloorPlanController::class, 'destroy'])->name('floorplan.destroy');

    // Counter Check-in
    Route::get('/checkin', [CheckinController::class, 'index'])->name('checkin.index');
    Route::post('/checkin/process', [CheckinController::class, 'process'])->name('checkin.process');

    // [BARU] Pengaturan Event (Settings)
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    
    // [BARU] Route Cetak ID Card
    Route::get('/participants/{id}/id-card', [ParticipantController::class, 'printIdCard'])->name('participants.idcard');
    
   Route::resource('categories', CategoryController::class)
        ->except(['create', 'show'])
        ->names('categories');

});

