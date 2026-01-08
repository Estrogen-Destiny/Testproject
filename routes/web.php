<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;

Route::get('/', [SiteController::class, 'index'])->name('index');
Route::post('/store', [SiteController::class, 'store'])->name('store');
Route::post('/recheck', [SiteController::class, 'recheckAll'])->name('recheckAll');
Route::delete('/delete/{site}', [SiteController::class, 'destroy'])->name('destroy');
