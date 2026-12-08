<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Livewire\CatalogPage;

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';

Route::get('/', [ProductController::class, 'showProducts'])->name('main');
Route::get('/admin', function () {
		return view('adminPanel', ['title' => 'Панель управления']);
	})->name('adminPanel');
	
Route::get('/catalog', CatalogPage::class)->defaults('title', 'Каталог товаров')->name('catalog');

