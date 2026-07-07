<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AnimalControllerApi;
use App\Http\Controllers\Web\AnimalController;
use Illuminate\Support\Facades\Route;

Route::get('/animals.json', [AnimalControllerApi::class, 'index']);
Route::get('/animals.json/{animal:name}', [AnimalControllerApi::class, 'show']);
Route::patch('/animals/increment/{animal:id}', [AnimalController::class, 'increment'])->name('animal.increment');
