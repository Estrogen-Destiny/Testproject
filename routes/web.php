<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController; // Importeer de controller bovenin voor schone code

// 1. Maak van de monitor de landingspagina
Route::get('/', [SiteController::class, 'index'])->name('index');

// 2. Zorg dat de 'store' actie (het formulier versturen) werkt
Route::post('/sites', [SiteController::class, 'store'])->name('store');

Route::post('/sites/recheck', [SiteController::class, 'recheckAll'])->name('recheckAll');
// Optioneel: Je kunt de resource behouden, maar bovenstaande is duidelijker voor nu.
