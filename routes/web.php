<?php

use App\Http\Controllers\AlertController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AlertController::class, 'create'])->name('alerts.create');
Route::post('/alertas', [AlertController::class, 'store'])->middleware('throttle:10,1')->name('alerts.store');
Route::get('/alertas/{alert}', [AlertController::class, 'show'])->name('alerts.show');
Route::post('/alertas/{alert}/cancelar', [AlertController::class, 'cancel'])->name('alerts.cancel');
