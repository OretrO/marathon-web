<?php

use App\Http\Controllers\CharacteristicController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserProfileController;

Route::get('/', [AccueilController::class, 'index'])->name("accueil");
Route::get('/article/{id}', [AccueilController::class, 'show'])->name("article.detail");

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");

Route::get('/home', function () {
    return view('home');
})->name("home");

// Routes Articles
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');

// Routes Users (Profil & Update)
Route::get('/users/{user}', [UserProfileController::class, 'show'])->name('users.show');
Route::patch('/users/{user}', [UserProfileController::class, 'update'])->name('users.update');

Route::post('/users/{user}/suivre', [UserProfileController::class, 'suivre'])
    ->middleware('auth') // Sécurité : il faut être connecté
    ->name('users.follow');