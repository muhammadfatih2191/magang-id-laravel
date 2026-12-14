<?php

use App\Http\Controllers\MagangController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MagangController::class, 'index'])->name('home');

// Ganti Bahasa (ID, EN, MS, AR)
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en', 'ms', 'ar'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('language.switch');

Route::get('/switch-role/{role}', [MagangController::class, 'switchRole'])->name('role.switch');

// Aksi Mahasiswa
Route::post('/internships/{internship}/apply', [MagangController::class, 'applyJob'])->name('internships.apply');
Route::post('/internships/{internship}/save', [MagangController::class, 'toggleSaveJob'])->name('internships.save');
Route::post('/candidate/profile', [MagangController::class, 'updateCandidateProfile'])->name('candidate.profile.update');

// Aksi Perusahaan
Route::post('/company/internships', [MagangController::class, 'storeInternship'])->name('company.internships.store');
Route::patch('/company/applications/{application}', [MagangController::class, 'updateApplicationStatus'])->name('company.applications.status');

// Aksi Admin
Route::patch('/admin/companies/{company}/verify', [MagangController::class, 'verifyCompany'])->name('admin.companies.verify');
Route::post('/admin/categories', [MagangController::class, 'storeCategory'])->name('admin.categories.store');

require __DIR__.'/auth.php';