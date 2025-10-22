<?php

use App\Http\Controllers\AuthorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\RatingController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [BookController::class, 'index'])->name('books.index');
Route::get('/authors', [AuthorController::class, 'top'])->name('authors.top');
Route::get('/books-by-author/{author}', function($authorId) {
    return \App\Models\Book::where('author_id', $authorId)->get();
});

Route::get('/ratings/create', [RatingController::class, 'create'])->name('ratings.create');
Route::post('/ratings/store', [RatingController::class, 'store'])->name('ratings.store');
