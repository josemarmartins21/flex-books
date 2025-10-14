<?php

namespace App\Http\Controllers;

use App\Http\Requests\LivroRequest;
use App\Models\Livro;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class LivroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $livros = Livro::orderByDesc('id')->paginate(5);
        return view('livros.index', ['livros' => $livros]);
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
    public function store(LivroRequest $request)
    {
        
        try {

            $request->validated();
            $dados = $request->all();

            $nomeImage = $this->validarImagem($request, 'imagem');

            
            $nomeLivro = $this->validarPDF($request, 'livro');
            
            if (!$nomeImage) {
                return back()->withInput()->with('file_error', 'Imagem invalida ou livro inválido');
            }

            Livro::create([
                'titulo' => $dados['titulo'],
                'categoria' => $dados['categoria'],
                'imagem' => $nomeImage,
                'descricao' => $dados['descricao'],
                'autor' => $dados['autor'],
                'data_lancamento' => $dados['data_lancamento'],
                'livro' => $nomeLivro,
            ]);
            

        // Redireciona para pagina principal se tudo for bem sucedido
        return redirect()->route('home')->with('sucesso', 'Livro registrado com sucesso!');

    } catch (Exception $err) {
            // Redireciona para pagina anterior caso aconteça algum erro
            return back()->withInput();
    }
        
        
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

    public function validarImagem(LivroRequest $request, string $imagem): string | bool
    {
        // Valida a imagem e retorna nome unico a ser salvo na DB
        if ($request->hasFile($imagem) && $request->file($imagem)->isValid()) {
            $extension = $request->file($imagem)->extension();

            $nomeImagem = md5($request->file($imagem)->getClientOriginalName() . strtotime('now')) . "." . $extension;
            
            $request->file($imagem)->move(public_path('/uploads'), $nomeImagem);

            return $nomeImagem;
        }

        return false;
    }

    // Valida o livro e retorna nome unico a ser salvo na DB
    public function validarPDF(LivroRequest $request, string $livro): string|bool
    {
        if ($request->hasFile($livro) && $request->file($livro)->isValid()) {
            $extension = $request->file($livro)->extension();

            $nomeLivro = md5($request->file($livro)->getClientOriginalName() . strtotime('now')) . "." . $extension;

            $request->file($livro)->move(public_path('/uploads/livros'), $nomeLivro);

            return $nomeLivro;
        }

        return false;
    }
}
