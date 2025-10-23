<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

// ✅ Halaman utama menampilkan daftar ToDo
Route::get('/', [TodoController::class, 'index'])->name('todos.index');

// ✅ Route resource lengkap (index, create, store, edit, update, destroy)
Route::resource('todos', TodoController::class);

// ✅ Route tambahan untuk fitur real-time ubah status (Selesai / Belum)
Route::put('/todos/{id}/toggle', [TodoController::class, 'toggleStatus'])->name('todos.toggle');
