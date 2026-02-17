<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// Route::get('/team', function() {
//     return view('pages.team.index');
// })->name('team.index');

require __DIR__.'/settings.php';
