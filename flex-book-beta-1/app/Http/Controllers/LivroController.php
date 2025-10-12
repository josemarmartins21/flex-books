<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Exception;
use Illuminate\Http\Request;

class LivroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('livros.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('livros.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store()
    {
        $request = json_decode(file_get_contents('php://input'), true);
        
        dd($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $livro = Livro::findOrFail($id);
            
            return view('livros.show', ['livro' => $livro]);

        } catch (Exception $err) {
            return back()->with('error', "Erro a carregar o livro");
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function categoria()
    {
        return view('livros.categorias');
    }

    // Mostrar categoria
    public function showCategory(string $categoria)
    {
        try {

            $livros = Livro::buscarCategoria($categoria);
           /*  print_r($livros);

         

            die; */
            return view('livros.show_category', ['livros' => $livros, 'categoria' => $categoria]);
           
        } catch (Exception $err) {
            
            return back()->with('error', "Erro: Categoria não encontrada " . $err->getMessage());
        }
    }
}
