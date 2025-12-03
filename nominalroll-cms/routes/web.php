<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NominalRollController;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/nominal-roll/{nominalRoll}/print', [NominalRollController::class, 'printPdf'])->name('nominal-roll.print');
Route::get('/nominal-roll/{nominalRoll}/view', [NominalRollController::class, 'viewPdf'])->name('nominal-roll.view');
Route::get('/nominal-roll/{nominalRoll}/download', [NominalRollController::class, 'downloadPdf'])->name('nominal-roll.download');
