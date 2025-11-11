<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Livro;
use Exception;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    private readonly Categoria $categoria;
    public function __construct()
    {
        $this->categoria = new Categoria();
    }
    public function categorias()    
    {
        $categorias = Categoria::all();

        return view('categorias.categorias', ['categorias' => $categorias]);
    }

    // Mostrar categoria
    public function showCategory(Categoria $categoria)
    {  
        try {

            $livros = Livro::select('id','titulo', 'imagem')->where('categoria_id', $categoria->id)->orderByDesc('id')->paginate(8);
    
           $dados = [
            'livros' => $livros, 
            'nome_categoria' => $categoria->nome,
            
           ];
  
           
            return view('categorias.show_category', $dados);
        } catch (Exception $err) {
            return back()->with('alert_error', "Erro ao carregar a categoria, por favor, consulte o web master.");
        }
    }
}
