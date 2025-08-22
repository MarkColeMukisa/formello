<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/index', function(){
    return view('index');
});

Route::get('/users', function(){ return redirect()->route('users.create'); });
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::get('/user/create', fn() => redirect()->route('users.create'));
Route::post('/users', [UserController::class, 'store'])->name('users.store');
