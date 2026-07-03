<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Home redirects to the materials manage page
Route::redirect('/', '/materials/manage');

/*
|--------------------------------------------------------------------------
| Step 1a: Category master - CRUD
|--------------------------------------------------------------------------
*/
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

/*
|--------------------------------------------------------------------------
| Step 1b: Materials - CRUD (add material with opening balance)
|--------------------------------------------------------------------------
*/
Route::get('/materials', [MaterialController::class, 'index'])->name('materials.index');
Route::post('/materials', [MaterialController::class, 'store'])->name('materials.store');
Route::get('/materials/{material}/edit', [MaterialController::class, 'edit'])->name('materials.edit');
Route::put('/materials/{material}', [MaterialController::class, 'update'])->name('materials.update');
Route::delete('/materials/{material}', [MaterialController::class, 'destroy'])->name('materials.destroy');

// AJAX endpoint - materials belonging to a chosen category (used on Step 2 form)
Route::get('/materials/by-category/{category}', [MaterialController::class, 'byCategory'])->name('materials.byCategory');

/*
|--------------------------------------------------------------------------
| Step 2: Inward - Outward quantity entry
|--------------------------------------------------------------------------
*/
Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');

/*
|--------------------------------------------------------------------------
| Step 3: Manage page - list materials with opening & current balance
|--------------------------------------------------------------------------
*/
Route::get('/materials-manage', [MaterialController::class, 'manage'])->name('materials.manage');