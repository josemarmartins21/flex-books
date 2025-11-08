<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Livro;
use Exception;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
     public function categorias()
    {
        $categorias = Categoria::all();
        dd($categorias);

        return view('livros.categorias', ['categorias' => $categorias]);
    }

    // Mostrar categoria
    public function showCategory(string $categoria)
    {
        /** Todoas a nossas categorias */
        $categorias = [
            'Romance',
            'Fantasia',
            'Ficção científica',
            'Autoajuda',
            'Biografia',
            'Educacao',
            'Tecnologia',
        ];
        /** Retorna a página anterior caso for enviada uma categoria não exphp artisan serveistente no sistema */
        if (!in_array(ucfirst($categoria), $categorias)) return view('errors.404');

        try {

            $livros = Livro::select('id','titulo', 'imagem')->where('categoria', 'like', '%' . $categoria . '%')->orderByDesc('id')->paginate(8);

           $dados = [
            'livros' => $livros, 
            'categoria' => $categoria,
            
           ];
           
            return view('livros.show_category', $dados);
        } catch (Exception $err) {
            return back()->with('alert_error', "Erro ao carregar a categoria, por favor, consulte o web master.");
        }
    }
}
