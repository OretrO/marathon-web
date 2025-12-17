<?php

use App\Http\Controllers\CharacteristicController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;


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

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');


Route::get('/users/{user}', [UserProfileController::class, 'show'])->name('users.show');
Route::patch('/users/{user}', [UserProfileController::class, 'update'])->name('users.update');
