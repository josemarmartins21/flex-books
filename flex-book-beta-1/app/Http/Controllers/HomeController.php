<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Livro;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {

      /*   dd(Livro::with('visualicaos')); */
        $livro_destacado = Livro::buscarDestacado();
        // Busca os ultimos 5 livros publicados
        $livros_recente = Livro::select('id', 'autor', 'titulo', 'imagem')->orderByDesc('created_at')->limit(5)->get();

        /**
         * Diminui o nª de caracteres do titulo do livro a para ser apresentado na view
         */ 
        foreach ($livros_recente as $livro) {
            $livro->titulo = Str::limit($livro->titulo, 18, '...');
        }

        $categorias = Categoria::select('*')->where('em_alta', 1)->limit(5)->get();
        return view('home', [
            'livro_destacado' => $livro_destacado,
            'livros_recente' => $livros_recente,
            'categorias' => $categorias
        ]);
    }


}
