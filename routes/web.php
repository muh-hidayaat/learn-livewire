<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\Login;
use App\Livewire\Index;


// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', Index::class)->name('home');
Route::get('login', Login::class)->name('login');
Route::get('register', Register::class)->name('register');
