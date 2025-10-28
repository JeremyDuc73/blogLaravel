<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;

// Page d'accueil
Route::get('/', function () {
    return view('home');
})->name('home');

// Routes d'authentification
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Routes pour les articles
Route::get('articles', [ArticleController::class, 'index'])->name('articles.index');

// Routes protégées pour les articles (nécessitent une authentification)
Route::middleware('auth')->group(function () {
    Route::get('articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('articles/{article:slug}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('articles/{article:slug}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('articles/{article:slug}', [ArticleController::class, 'destroy'])->name('articles.destroy');
});

// Route pour afficher un article (doit être en dernier pour éviter les conflits)
Route::get('articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
