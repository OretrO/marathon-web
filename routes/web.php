<?php

use App\Http\Controllers\CharacteristicController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Models\Article;


Route::get('/', [AccueilController::class, 'index'])->name("accueil");
Route::get('/article/{id}', [AccueilController::class, 'show'])->name("article.detail");

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");

Route::get('/home', function () {
    $user = Auth::user();

    if (!$user) {
        return redirect()->route('login');
    }

    $user->loadCount(['suiveurs', 'suivis']);

    $articles = Article::latest()->take(10)->get();

    return view('home', compact('user', 'articles'));

})->name("home");

Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');

// Routes protégées pour la création et gestion d'articles
Route::middleware('auth')->group(function () {
    Route::get('/my-articles', [ArticleController::class, 'myArticles'])->name('articles.my');
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
});

// Route avec paramètre doit être après les routes plus spécifiques
Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('articles.show');

// édition d'un article (seul le propriétaire connecté peut accéder)
Route::get('/articles/{id}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
Route::patch('/articles/{id}', [ArticleController::class, 'update'])->name('articles.update');


Route::get('/users/{user}', [UserProfileController::class, 'show'])->name('users.show');
Route::patch('/users/{user}', [UserProfileController::class, 'update'])->name('users.update');

Route::post('/users/{user}/suivre', [UserProfileController::class, 'suivre'])
    ->middleware('auth') // Sécurité : il faut être connecté
    ->name('users.follow');
// caractéristiques: index et show
Route::get('/rythmes', [CharacteristicController::class, 'indexRythmes'])->name('rythmes.index');
Route::get('/rythmes/{rythme}', [CharacteristicController::class, 'byRythme'])->name('rythmes.show');

Route::get('/accessibilites', [CharacteristicController::class, 'indexAccessibilites'])->name('accessibilites.index');
Route::get('/accessibilites/{accessibilite}', [CharacteristicController::class, 'byAccessibilite'])->name('accessibilites.show');
