<?php

use App\Http\Controllers\CharacteristicController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Article;


// Page d'accueil
Route::get('/', [AccueilController::class, 'index'])->name("accueil");
Route::get('/article/{id}', [AccueilController::class, 'show'])->name("article.detail");

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth') // On protège la route ici
    ->name("home");

// Articles
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

// création d'article
Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create')->middleware('auth');
Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store')->middleware('auth');

// page 'mes articles'
Route::get('/articles/my-articles', [ArticleController::class, 'myArticles'])->name('articles.my')->middleware('auth');

// édition d'un article
Route::get('/articles/{id}/edit', [ArticleController::class, 'edit'])->name('articles.edit');

Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');
Route::patch('/articles/{id}', [ArticleController::class, 'update'])->name('articles.update');
Route::patch('/articles/{article}/toggle-status', [ArticleController::class, 'toggleStatus'])
    ->name('articles.toggleStatus')
    ->middleware('auth');
Route::post('/articles/{article}/commentaires', [ArticleController::class, 'storeComment'])
    ->name('articles.storeComment')
    ->middleware('auth');

// Likes
Route::post('/articles/{article}/like', [LikeController::class, 'toggle'])
    ->name('articles.like')
    ->middleware('auth');


// Users
Route::get('/users/{user}', [UserProfileController::class, 'show'])->name('users.show');
Route::patch('/users/{user}', [UserProfileController::class, 'update'])->name('users.update');

Route::post('/users/{user}/suivre', [UserProfileController::class, 'suivre'])
    ->middleware('auth')
    ->name('users.follow');

// Caractéristiques
Route::get('/rythmes', [CharacteristicController::class, 'indexRythmes'])->name('rythmes.index');
Route::get('/rythmes/{rythme}', [CharacteristicController::class, 'byRythme'])->name('rythmes.show');

Route::get('/accessibilites', [CharacteristicController::class, 'indexAccessibilites'])->name('accessibilites.index');
Route::get('/accessibilites/{accessibilite}', [CharacteristicController::class, 'byAccessibilite'])->name('accessibilites.show');

// Conclusions (ajoutées)
Route::get('/conclusions', [CharacteristicController::class, 'indexConclusions'])->name('conclusions.index');
Route::get('/conclusions/{conclusion}', [CharacteristicController::class, 'byConclusion'])->name('conclusions.show');


// Wiki
Route::get('/wiki', function () {
    return view('wiki');
})->name("wiki");