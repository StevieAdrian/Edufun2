<?php

use App\Http\Controllers\PopularController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\WriterController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [ArticleController::class, 'getArticles']);
Route::get('/article/{id}', [ArticleController::class, 'getOneArticle'])->name('article.details');
Route::get('/search', [ArticleController::class, 'searchArticle'])->name('articles.search');
// Route::get('/search/{keyword}', [ArticleController::class, 'searchArticle'])->name('articles.search');

Route::get('/writers', [WriterController::class, 'getWriters']);

Route::get('/category/{id}', [CategoryController::class, 'getCategory']);

Route::get('/popular/{id?}', [PopularController::class, 'pageCount'])->name('popular');
