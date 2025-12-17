<?php

use App\Http\Controllers\CharacteristicController;
use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\Article;

// Routes d'authentification
Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest')->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended(route('home'));
    }

    throw ValidationException::withMessages([
        'email' => ['Les informations d\'identification fournies sont incorrectes.'],
    ]);
});

Route::get('/register', function () {
    return view('auth.register');
})->middleware('guest')->name('register');

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    Auth::login($user);
    return redirect()->route('home');
});

Route::post('/logout', function (Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('accueil');
})->middleware('auth')->name('logout');

// Page d'accueil
Route::get('/', [AccueilController::class, 'index'])->name("accueil");
Route::get('/article/{id}', [AccueilController::class, 'show'])->name("article.detail");

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");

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