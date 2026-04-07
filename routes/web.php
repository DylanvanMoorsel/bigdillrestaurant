<?php
 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\RestaurantController;
use Illuminate\Support\Facades\Route;
 
// Homepagina
Route::get('/', function () {
    return view('home');
})->name('home');
 
// Menukaart (publiek toegankelijk)
Route::get('/menukaart', [MenuItemController::class, 'index'])->name('menu.index');
 
// Contactpagina (publiek toegankelijk)
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
 
// Login / Logout
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
 
// Beveiligde routes (alleen voor ingelogde eigenaar/medewerkers)
Route::middleware('auth')->group(function () {
 
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
 
    // Restaurants beheren
    Route::resource('restaurants', RestaurantController::class);
 
    // Menu beheren
    Route::resource('menu', MenuItemController::class)->except(['index']);
 
    // Contactberichten inzien
    Route::get('/berichten', [ContactController::class, 'berichten'])->name('contact.berichten');
    Route::patch('/berichten/{contactBericht}/gelezen', [ContactController::class, 'gelezen'])->name('contact.gelezen');
});
 