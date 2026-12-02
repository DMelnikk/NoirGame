<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;



Route::get('/', function () {
    return Inertia::render('Home', [
        'caseTitle' => 'Дело №1: Смерть в оранжерее',
    ]);
});


Route::get('/briefing', function () {
   return Inertia::render('Briefing',[
      'victim' => 'Profesor Arkadiy',
      'location' => 'GreenHouse mansion Velski'
   ]);
});
