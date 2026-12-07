<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProduitController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bonjour', function () {
    return view('bonjour');
});

Route::get('/contact', function () {
    return 'Page contact';
});

Route::get('/produits', [ProduitController::class, 'index']);

Route::get('/produits/{id}', [ProduitController::class, 'show'])
    ->whereNumber('id');