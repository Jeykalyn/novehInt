<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPortfolioController;
use App\Http\Controllers\Admin\AdminInquiryController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminHomepageController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/',          [PageController::class, 'home'])->name('home');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/services',  [PageController::class, 'services'])->name('services');
Route::get('/about',     [PageController::class, 'about'])->name('about');
Route::get('/contact',   [PageController::class, 'contact'])->name('contact');
Route::post('/contact',  [ContactController::class, 'send'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login',  [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| ADMIN PROTECTED ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Portfolio
    Route::get('/portfolio',                [AdminPortfolioController::class, 'index'])->name('portfolio');
    Route::get('/portfolio/create',         [AdminPortfolioController::class, 'create'])->name('portfolio.create');
    Route::post('/portfolio',               [AdminPortfolioController::class, 'store'])->name('portfolio.store');
    Route::get('/portfolio/{project}/edit', [AdminPortfolioController::class, 'edit'])->name('portfolio.edit');
    Route::match(['PUT', 'PATCH'], '/portfolio/{project}', [AdminPortfolioController::class, 'update'])->name('portfolio.update'); // PATCH supports file uploads
    Route::delete('/portfolio/{project}',   [AdminPortfolioController::class, 'destroy'])->name('portfolio.destroy');

    // Inquiries
    Route::get('/inquiries',              [AdminInquiryController::class, 'index'])->name('inquiries');
    Route::get('/inquiries/{inquiry}',    [AdminInquiryController::class, 'show'])->name('inquiries.show');
    Route::patch('/inquiries/{inquiry}/read', [AdminInquiryController::class, 'markRead'])->name('inquiries.read');

    // Services
    Route::get('/services',           [AdminServiceController::class, 'index'])->name('services');
    Route::get('/services/{id}/edit', [AdminServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{id}',      [AdminServiceController::class, 'update'])->name('services.update');

    // Homepage
    Route::get('/homepage',       [AdminHomepageController::class, 'index'])->name('homepage');
    Route::put('/homepage',       [AdminHomepageController::class, 'update'])->name('homepage.update');
    Route::post('/homepage/hero', [AdminHomepageController::class, 'uploadHero'])->name('homepage.hero');

    // Bookings + Scheduler (Add-ons)
    Route::get('/bookings',  fn() => view('admin.bookings'))->name('bookings');
    Route::get('/scheduler', fn() => view('admin.scheduler'))->name('scheduler');
});
