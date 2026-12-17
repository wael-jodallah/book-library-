
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;

use App\Http\Controllers\AboutController;

use App\Http\Controllers\BookController;

use App\Http\Controllers\ContactController;


Route::get('/', [HomeController::class, 'index'])
    ->name('home');


Route::get('/about', AboutController::class)
    ->name('about');


Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'send'])
    ->name('contact.send');


Route::resource('books', BookController::class)
    ->only(['index', 'show']);


Route::fallback(function () {
    return response('Page not found', 404);
});
