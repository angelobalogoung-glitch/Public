<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes protégées Admin
Route::middleware(['auth'])->group(function () {
    // Dashboard Admin (gère à la fois l'affichage général et le filtrage par date via ?date=YYYY-MM-DD)
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Gestion des membres
    Route::post('/admin/members', [AdminController::class, 'storeMember'])->name('admin.member.store');
    Route::get('/admin/members/{id}/edit', [AdminController::class, 'editMember'])->name('admin.member.edit');
    Route::put('/admin/members/{id}', [AdminController::class, 'updateMember'])->name('admin.member.update');
    Route::delete('/admin/members/{id}', [AdminController::class, 'destroyMember'])->name('admin.member.destroy');

    // Gestion des cotisations / versements
    Route::post('/admin/contributions', [AdminController::class, 'storeContribution'])->name('admin.contribution.store');
    
    // Exports & Backup
    Route::get('/admin/export-pdf', [AdminController::class, 'exportPdf'])->name('admin.export.pdf');
    Route::get('/admin/backup', [AdminController::class, 'backupDatabase'])->name('admin.backup');
    
    // Route Espace Membre
    Route::get('/member/dashboard', [MemberController::class, 'dashboard'])->name('member.dashboard');
});