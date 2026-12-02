<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/briefing', function () {
   return Inertia::render('Briefing',[
      'victim' => 'Profesor Arkadiy',
      'location' => 'GreenHouse mansion Velski'
   ]);
});
