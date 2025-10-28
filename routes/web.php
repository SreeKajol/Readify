<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AddBookContoller;

Route::get('/', [AddBookContoller::class, 'welcome']);

Route::get('/add', [AddBookContoller::class, 'addBook']);
Route::post('/upload', [AddBookContoller::class, 'uploadBook']);
Route::get('/view', [AddBookContoller::class, 'viewBooks']);

Route::get('/delete/{id}', [AddBookContoller::class, 'deleteBook']);


Route::get('/update/{id}', [AddBookContoller::class, 'updateBook']);

Route::post('/updateSubmit/{id}', [AddBookContoller::class, 'updateBookSubmit']);

Route::get('/search', [AddBookContoller::class, 'searchBooks']);