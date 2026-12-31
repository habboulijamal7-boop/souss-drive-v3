<?php
use App\Http\Controllers\SiteController as S;
use Illuminate\Support\Facades\Route;
Route::get('/', [S::class,'home'])->name('home');
Route::get('/cars/{car}', [S::class,'show'])->name('cars.show');
Route::post('/cars/{car}/book', [S::class,'book'])->middleware('throttle:10,1')->name('cars.book');
