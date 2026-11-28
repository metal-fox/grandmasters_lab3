<?php

use App\Http\Controllers\GrandmasterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('grandmasters.index');
});

Route::resource('grandmasters', GrandmasterController::class);
