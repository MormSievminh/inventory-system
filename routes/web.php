<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\ModelController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SizeController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BaseUnitController; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('auth.login');
})->name('index');

Route::get('about', function () {
    return view('about');
})->name('about');

Route::get('product', function () {
    return view('product');
})->name('product');

Route::get('contact', function () {
    return view('contact');
})->name('contact');

// Authentication Routes
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('roles', RoleController::class);
Route::resource('users', UserController::class);       
Route::resource('colors', ColorController::class);
Route::resource('models', ModelController::class);
Route::resource('branches', BranchController::class);
Route::resource('sizes', SizeController::class);
Route::resource('units', UnitController::class);
Route::resource('categories', CategoryController::class); 
Route::resource('base_units', BaseUnitController::class); 