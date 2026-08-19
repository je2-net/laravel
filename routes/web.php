<?php

use App\Livewire\Roles;
use App\Livewire\Users;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::view('/forms', 'forms');

Route::middleware('auth')->group(function () {
    Route::livewire('/users', Users::class)->name('users.index');
    Route::livewire('/roles', Roles::class)->name('roles.index');
});
