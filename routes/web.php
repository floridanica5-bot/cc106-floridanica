<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::middleware(['auth'])->group(function () {
    // Enter your routes here:

    Route::livewire('/', 'med-track-manager')->name('home');
    Route::livewire('/dashboard', 'med-track-manager')->name('dashboard');
    Route::livewire('/medtrack', 'med-track-manager')->name('medtrack');
});