<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('participantes', App\Livewire\Participantes\Index::class)
    ->middleware(['auth'])
    ->name('participantes.index');

require __DIR__.'/auth.php';
