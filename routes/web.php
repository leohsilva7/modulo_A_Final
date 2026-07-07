<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Web\AnimalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->middleware(['guest']);

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
    Route::get('/animals', [AnimalController::class, 'index'])->name('animal.index');
    Route::get('/animals/new', [AnimalController::class, 'create'])->name('animal.create');
    Route::post('animals/new', [AnimalController::class, 'store'])->name('animal.store');
    Route::get('/animals/edit/{animal:id}', [AnimalController::class, 'edit'])->name('animal.edit');
    Route::put('/animals/edit/{animal:id}', [AnimalController::class, 'update'])->name('animal.update');
    Route::delete('/animals/delete/{animal:id}', [AnimalController::class, 'destroy'])->name('animal.destroy');
});
Route::get('/animals/{filepath}', fn (string $filepath) => response()->file(storage_path("app/public/animals/$filepath")))->where('filepath', '.*');
