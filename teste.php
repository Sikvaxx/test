<?php

use App\Http\Controllers\ProductController;
use Iluminate\Support\Facades\Route;

Route::get('/produto/{id}', [UserProfileController::class, 'show'])->where('id', '[0-9]+')->name('product');

Route::get('/a/{a}/{b}/{c}', function ($a, $morango, $doAmor) {
    echo "ROTA A" . $a . " " . $morango . " " . $doAmor;
})->where('a', '[0-9]+')->name('adagoberto');