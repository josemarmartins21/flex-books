<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LivroController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/livros', [LivroController::class, 'index'])->name('livros.index');
Route::get('/categorias', [LivroController::class, 'categoria'])->name('livros.categoria');

Route::get('/livros/create', [LivroController::class, 'create'])->name('livros.create');

Route::get('/livro/{categoria}', [LivroController::class, 'showCategory'])->name('livros.show_categoria');

Route::get('/livros/{id}', [LivroController::class, 'show'])->name('livros.show');

Route::get('/livros/create', [LivroController::class, 'create'])->name('livros.create');

Route::post('/livros', [LivroController::class, 'store'])->name('livros.store');
