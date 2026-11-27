<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\MenuController;

Route::get('/', function () {
    return redirect('/menu');
});

Route::get('/menu', [MenuController::class, 'index'])
    ->name('customer.menu');