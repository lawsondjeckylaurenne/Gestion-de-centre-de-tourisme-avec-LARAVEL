<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\controlformulaire;
use App\Http\Controllers\SignController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/reservation', function () {
    return view('reservation');
});

Route::get('/acceuil', function () {
    return view('welcome');
});

Route::get('/lieux', function () {
    return view('lieux');
});

Route::get('/inscription', function () {
    return view('sign');
});

Route::get('/signup', function () {
    return view('sign');
});

Route::get('/billet', function () {
    return view('billet');
});

Route::get('/payement', function () {
    return view('payement');
});

Route::get('/option', function () {
    return view('option');
});

Route::get('/user', function () {
    return view('admin.login');
});

Route::get('/login2', function () {
    return view('login');
});

Route::post('/signup', [SignController::class, 'signup'])->name('signup.submit');
Route::post('/submit', [ReservationController::class, 'store'])->name('reservation.store');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [UserController::class, 'authenticate'])->name('login.submit');
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
});

Route::resource('reservations', ReservationController::class);

Route::get('/charge', [ReservationController::class, 'index'])->name('charge');  // Ajoutez le nom ici
