<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboard;
use App\Http\Controllers\Seller\PropertyManageController;
use App\Http\Controllers\Seller\DocumentController as SellerDocumentController;
use App\Http\Controllers\Buyer\DashboardController as BuyerDashboard;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\PropertyAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Admin\ReportAdminController;
use App\Http\Controllers\Verifier\VerificationController;

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/biens', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/biens/{property:slug}', [PropertyController::class, 'show'])->name('properties.show');
Route::get('/pages/cgu', fn() => view('pages.cgu'))->name('pages.cgu');
Route::get('/pages/confidentialite', fn() => view('pages.confidentialite'))->name('pages.privacy');
Route::get('/pages/a-propos', fn() => view('pages.about'))->name('pages.about');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [LoginController::class, 'showForm'])->name('login');
    Route::post('/connexion', [LoginController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/inscription', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/inscription', [RegisterController::class, 'register'])->middleware('throttle:10,5');
    Route::get('/mot-de-passe-oublie', [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/mot-de-passe-oublie', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email')->middleware('throttle:3,1');
    Route::get('/reinitialiser-mot-de-passe/{token}', [ResetPasswordController::class, 'showForm'])->name('password.reset');
    Route::post('/reinitialiser-mot-de-passe', [ResetPasswordController::class, 'reset'])->name('password.update')->middleware('throttle:5,1');

    // Two-factor authentication for mandataires/héritiers
    Route::get('/verification-2fa', [TwoFactorController::class, 'showVerifyForm'])->name('2fa.verify');
    Route::post('/verification-2fa', [TwoFactorController::class, 'verify'])->name('2fa.verify.submit')->middleware('throttle:5,1');
    Route::post('/verification-2fa/renvoyer', [TwoFactorController::class, 'resend'])->name('2fa.resend')->middleware('throttle:3,1');
});
Route::post('/deconnexion', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated users
Route::middleware('auth')->group(function () {
    // Secure document download (private disk)
    Route::get('/documents/{document}/telecharger', [DocumentController::class, 'download'])->name('documents.download');

    // Favorites (AJAX) — rate limited
    Route::post('/biens/{property}/favori', [PropertyController::class, 'toggleFavorite'])
        ->name('properties.favorite')
        ->middleware('throttle:30,1');

    // Visit requests — rate limited
    Route::post('/biens/{property}/visite', [VisitController::class, 'store'])
        ->name('visits.store')
        ->middleware('throttle:10,5');

    // Reservations — rate limited
    Route::post('/biens/{property}/reservation', [ReservationController::class, 'store'])
        ->name('reservations.store')
        ->middleware('throttle:5,5');
    Route::post('/reservations/{reservation}/repondre', [ReservationController::class, 'sellerRespond'])
        ->name('reservations.respond');

    // Reports — rate limited
    Route::post('/biens/{property}/signaler', [ReportController::class, 'store'])
        ->name('reports.store')
        ->middleware('throttle:5,10');

    // Visit respond
    Route::post('/visites/{visit}/repondre', [VisitController::class, 'respond'])->name('visits.respond');

    // Notifications center
    Route::get('/notifications', [BuyerDashboard::class, 'notifications'])->name('notifications.index');
    Route::post('/notifications/{notification}/lu', [BuyerDashboard::class, 'markNotificationRead'])->name('notifications.read');
});

// Buyer
Route::middleware(['auth', 'role:buyer'])->prefix('acheteur')->name('buyer.')->group(function () {
    Route::get('/tableau-de-bord', [BuyerDashboard::class, 'index'])->name('dashboard');
    Route::get('/favoris', [BuyerDashboard::class, 'favorites'])->name('favorites');
});

// Seller
Route::middleware(['auth', 'role:seller'])->prefix('vendeur')->name('seller.')->group(function () {
    Route::get('/en-attente', [SellerDashboard::class, 'pending'])->name('pending');
    Route::middleware('verified.seller')->group(function () {
        Route::get('/tableau-de-bord', [SellerDashboard::class, 'index'])->name('dashboard');
        Route::resource('biens', PropertyManageController::class)
            ->parameters(['biens' => 'property'])
            ->names('properties');
        Route::post('/biens/{property}/document', [PropertyManageController::class, 'addDocument'])->name('properties.document');
    });
    // Documents vendeur (accessible même si pas encore vérifié)
    Route::get('/documents', [SellerDocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [SellerDocumentController::class, 'store'])->name('documents.store');
    Route::delete('/documents/{document}', [SellerDocumentController::class, 'destroy'])->name('documents.destroy');
});

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/tableau-de-bord', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/biens', [PropertyAdminController::class, 'index'])->name('properties.index');
    Route::get('/biens/{property}', [PropertyAdminController::class, 'show'])->name('properties.show');
    Route::post('/biens/{property}/approuver', [PropertyAdminController::class, 'approve'])->name('properties.approve');
    Route::post('/biens/{property}/rejeter', [PropertyAdminController::class, 'reject'])->name('properties.reject');
    Route::post('/biens/{property}/suspendre', [PropertyAdminController::class, 'suspend'])->name('properties.suspend');
    Route::get('/utilisateurs', [UserAdminController::class, 'index'])->name('users.index');
    Route::get('/utilisateurs/{user}', [UserAdminController::class, 'show'])->name('users.show');
    Route::post('/utilisateurs/{user}/verifier', [UserAdminController::class, 'verify'])->name('users.verify');
    Route::post('/utilisateurs/{user}/rejeter', [UserAdminController::class, 'reject'])->name('users.reject');
    Route::post('/utilisateurs/{user}/suspendre', [UserAdminController::class, 'suspend'])->name('users.suspend');
    // Reports management
    Route::get('/signalements', [ReportAdminController::class, 'index'])->name('reports.index');
    Route::get('/signalements/{report}', [ReportAdminController::class, 'show'])->name('reports.show');
    Route::post('/signalements/{report}/traiter', [ReportAdminController::class, 'process'])->name('reports.process');
});

// Verifier
Route::middleware(['auth', 'role:verifier'])->prefix('verificateur')->name('verifier.')->group(function () {
    Route::get('/tableau-de-bord', [VerificationController::class, 'index'])->name('dashboard');
    Route::get('/bien/{property}', [VerificationController::class, 'show'])->name('verify');
    Route::post('/bien/{property}', [VerificationController::class, 'update'])->name('verify.update');
});
