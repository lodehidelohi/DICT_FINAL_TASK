<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
// routes/web.php
use App\Http\Controllers\RentalController;

Route::get('/', fn() => redirect()->route('rentals.index'));
Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
Route::get('/rentals/create', [RentalController::class, 'create'])->name('rentals.create');
Route::post('/rentals', [RentalController::class, 'store'])->name('rentals.store');
Route::patch('/rentals/{id}/cancel', [RentalController::class, 'cancel'])->name('rentals.cancel');