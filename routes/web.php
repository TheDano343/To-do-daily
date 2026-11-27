<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware(['auth'])->group(function()
{
    Route::livewire('/gestion','pages::gestion.gestion');
    Route::livewire('/dashboard','pages::dashboard.dashboard');
    Route::livewire('/restauracion','pages::restauracion.restauracion');
});


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
