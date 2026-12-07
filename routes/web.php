<?php

use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::post('/locale', LocaleController::class)->name('locale.update');

Route::get('/', function () {
    return Inertia::render('Home', [
        'caseTitle' => __('Case #1: Death in the greenhouse'),
    ]);
});

Route::get('/briefing', function () {
    return Inertia::render('Briefing', [
        'victim' => 'Profesor Arkadiy',
        'location' => 'GreenHouse mansion Velski',
    ]);
});
