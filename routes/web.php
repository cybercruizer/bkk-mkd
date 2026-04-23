<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/register', 'pages::auth.register')->name('register');
Route::livewire('/login', 'pages::auth.login')->name('login');
Route::livewire('/perusahaan', 'pages::perusahaan.index')->name('perusahaan.index');

Route::middleware('auth')->group(function () {
    // Dashboard (Tersedia untuk semua role)
    // Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::livewire('/dashboard', 'pages::dashboard')->name('dashboard');

    // Route khusus User (Pencari Kerja)
    Route::middleware('role:user')->group(function () {
        Route::livewire('/jobs', 'pages::jobs.index')->name('jobs.index');
        Route::livewire('/jobs/{lowongan}/apply', 'pages::jobs.apply')->name('jobs.apply');
        Route::livewire('/my-applications', 'pages::applications.user-index')->name('my-applications');
    });

    // Route khusus Company
    Route::middleware('role:company')->group(function () {
        Route::livewire('/company/jobs/create', 'pages::jobs.create')->name('jobs.create');
        Route::livewire('/company/jobs/{lowongan}/edit', 'pages::jobs.company-edit')->name('jobs.edit');
        Route::livewire('/company/jobs', 'pages::jobs.company-index')->name('company.jobs.index');
        Route::livewire('/company/applications', 'pages::applications.company-index')->name('applications.index');
        Route::livewire('/company/applications/{application}/review', 'pages::applications.review')->name('applications.review');
    });

    // Logout
    Route::post('/logout', function () {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');

    // Catatan: Pastikan Anda membuat middleware `role` secara terpisah di app/Http/Middleware/CheckRole.php
});
