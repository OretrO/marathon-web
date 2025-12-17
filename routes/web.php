<?php

use App\Http\Controllers\CharacteristicController;
use App\Http\Controllers\UserProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
})->name("accueil");

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");

Route::get('/home', function () {
    return view('home');
})->name("home");

Route::get('/users/{user}', [UserProfileController::class, 'show'])->name('users.show');
Route::patch('/users/{user}', [UserProfileController::class, 'update'])->name('users.update');
Route::get('/rythmes/{rythme}', [CharacteristicController::class, 'byRythme'])->name('rythmes.show');
Route::get('/accessibilites/{accessibilite}', [CharacteristicController::class, 'byAccessibilite'])->name('accessibilites.show');
