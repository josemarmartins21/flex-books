<?php

use App\Http\Controllers\CategoriaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\SobreController;
use App\Http\Controllers\VisitanteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

// Retorna apenas a view sobre
// Route::get('/sobre',[SobreController::class])->name('sobre');
Route::get('/sobre', function() {
    return view('sobre');
})->name('sobre');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/categorias', [CategoriaController::class, 'categorias'])->name('categorias.categorias');
Route::get('/livros-show-category/{categoria}', [CategoriaController::class, 'showCategory'])->name('categorias.show_categoria');
Route::get('/dashboard', [LivroController::class, 'index'])->name('livros.index')->middleware('auth');
Route::resource('livros', LivroController::class);


Route::group(['middleware' => ['auth']], function() {
    Route::get('/livros/create', [LivroController::class, 'create'])->name('livros.create');
    
});
Route::post('/visitantes',VisitanteController::class)->name('visitantes.store');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
]);

