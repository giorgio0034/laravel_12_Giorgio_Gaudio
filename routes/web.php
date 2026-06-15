<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;



Route::get('/', [PublicController::class,'homepage'])->name('homepage');

//ArticleController


//CREATE
Route::get('articles/create', [ArticleController::class,'create'])->name('articles.create');

//INDEX
Route::get('articles/index', [ArticleController::class,'index'])->name('articles.index');

//SHOW
Route::get('articles/show/{article}', [ArticleController::class,'show'])->name('articles.show');

//EDIT
Route::get('articles/edit/{article}', [ArticleController::class,'edit'])->name('articles.edit');


