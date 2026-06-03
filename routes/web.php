<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/login', function () {
//     return 'Login page';
// })->name('login');

Route::view('/', 'layout')->name('layout');

Route::view('/library', 'library')->name('library');

// Route::view('/dashboard', 'dashboard')->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/movies', function () {
    return view('movies');
})->name('movies');

Route::get('/books', [BookController::class, 'index'])->name('books');

Route::get('/books/create', [BookController::class, 'create'])
    ->name('books.create');

Route::post('/books/store', [BookController::class, 'store'])
    ->name('books.store');

Route::get('/books/edit/{id}', [BookController::class, 'edit'])
    ->name('books.edit');

Route::post('/books/update/{id}', [BookController::class, 'update'])
    ->name('books.update');

Route::delete('/books/delete/{id}', [BookController::class, 'destroy'])
    ->name('books.delete');

Route::get('/myprofile', [ProfileController::class, 'index'])->name('myprofile');
Route::put('/myprofile/update/{id}', [ProfileController::class, 'update'])->name('myprofile.update');

Route::get('/mysettings', function () {
    return view('mysettings');
})->name('mysettings');

Route::get('/register', function () {
    return view('registration');
})->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::get('/login', function () {
    if (session()->has('user_id')) {
        return redirect()->route('dashboard')->with('success', 'You are already logged in.');
    }

    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::view('/movies', 'movies')->name('movies');

// Route::view('/authors', 'author')->name('authors');

Route::get('/authors', [AuthorController::class, 'index'])->name('authors.index');
Route::get('/authors/create', [AuthorController::class, 'create'])->name('authors.create');
Route::post('/authors/store', [AuthorController::class, 'store'])->name('authors.store');
Route::get('/authors/edit/{id}', [AuthorController::class, 'edit'])->name('authors.edit');
Route::put('/authors/update/{id}', [AuthorController::class, 'update'])->name('authors.update');
Route::delete('/authors/delete/{id}', [AuthorController::class, 'destroy'])->name('authors.delete');

// Route::post('/login', function (Request $request) {
//     $request->validate([
//         'email' => ['required', 'email'],
//         'password' => ['required'],
//     ]);

//     return back()
//         ->withInput($request->only('email', 'remember'))
//         ->with('status', 'Login form submitted. Add Laravel auth logic here next.');
// })->name('login.submit');
