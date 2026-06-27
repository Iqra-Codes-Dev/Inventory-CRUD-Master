<?php

use App\Http\Controllers\MedicineController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('user', [MedicineController::class, 'index'])->name('index');
Route::get('use', [MedicineController::class, 'create'])->name('create');
Route::post('store', [MedicineController::class, 'store'])->name('store');
Route::get('edit/{id}', [MedicineController::class, 'edit'])->name('edit');
Route::post('update/{id}', [MedicineController::class, 'update'])->name('update');
Route::delete('/delete/{id}', [MedicineController::class, 'destroy'])->name('delete');
