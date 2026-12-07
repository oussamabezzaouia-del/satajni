<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\CompanyInternshipController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InternshipController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/offres', [InternshipController::class, 'index'])->name('internships.index');
Route::get('/offres/{internship}', [InternshipController::class, 'show'])->name('internships.show');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
    Route::get('/inscription', [AuthController::class, 'showRegistration'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard.redirect');
    Route::post('/notifications/{notification}/read', [DashboardController::class, 'readNotification'])->name('notifications.read');

    Route::prefix('etudiant')->middleware('role:student')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'student'])->name('dashboard.student');
        Route::get('/offres/{internship}/candidature', [ApplicationController::class, 'create'])->name('applications.create');
        Route::post('/offres/{internship}/candidature', [ApplicationController::class, 'store'])->name('applications.store');
    });

    Route::prefix('entreprise')->middleware('role:company')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'company'])->name('dashboard.company');
        Route::get('/offres', [CompanyInternshipController::class, 'index'])->name('company.internships.index');
        Route::get('/offres/creation', [CompanyInternshipController::class, 'create'])->name('company.internships.create');
        Route::post('/offres', [CompanyInternshipController::class, 'store'])->name('company.internships.store');
        Route::delete('/offres/{internship}', [CompanyInternshipController::class, 'destroy'])->name('company.internships.destroy');
        Route::get('/candidatures', [CompanyInternshipController::class, 'applications'])->name('company.applications.index');
        Route::get('/candidatures/{application}', [CompanyInternshipController::class, 'application'])->name('company.applications.show');
        Route::patch('/candidatures/{application}/accepter', [CompanyInternshipController::class, 'acceptApplication'])->name('company.applications.accept');
        Route::patch('/candidatures/{application}/refuser', [CompanyInternshipController::class, 'rejectApplication'])->name('company.applications.reject');
        Route::get('/candidatures/{application}/cv', [CompanyInternshipController::class, 'downloadCv'])->name('company.applications.cv');
    });

    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard.admin');
    });
});
