<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; // <--- INI KUNCINYA, JANGAN LUPA

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::resource('products', ProductController::class);