<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\VisitanteController;

// Retorna apenas a view sobre
Route::get('/sobre', function() {
    return view('sobre');
})->name('sobre');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/livros', [LivroController::class, 'index'])->name('livros.index');
Route::get('/categorias', [LivroController::class, 'categorias'])->name('livros.categorias');
Route::get('/livros/create', [LivroController::class, 'create'])->name('livros.create');
Route::get('/livros-show-category/{categoria}', [LivroController::class, 'showCategory'])->name('livros.show_categoria');
Route::get('/livros/{livro}/show', [LivroController::class, 'show'])->name('livros.show');
Route::get('/livros/create', [LivroController::class, 'create'])->name('livros.create');
Route::post('/livros', [LivroController::class, 'store'])->name('livros.store');
Route::get('livro-edit/{livro}', [LivroController::class, 'edit'])->name('livros.edit');
Route::put('/livro-update/{livro}', [LivroController::class, 'update'])->name('livros.update');
Route::delete('/livro-destroy/{livro}', [LivroController::class, 'destroy'])->name('livros.destroy');
Route::get('/uploads/livros/{id}', [LivroController::class, 'contarDownload'])->name('livros.contarDonwload');
Route::post('/visitantes', [VisitanteController::class, 'store'])->name('visitante.store');
