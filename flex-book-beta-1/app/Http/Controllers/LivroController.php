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
        $livros = Livro::orderByDesc('id')->paginate(2);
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
            $nomeImage = $this->validarFicheiros($request, 'imagem');
            $nomeLivro = $this->validarFicheiros($request, 'livro');

            Livro::create([
                'titulo' => ucwords($dados['titulo']),
                'categoria' => ucfirst($dados['categoria']),
                'imagem' => $nomeImage ? $nomeImage : 'capa.jpg',
                'descricao' => ucfirst($dados['descricao']),
                'autor' => ucwords($dados['autor']),
                'data_lancamento' => $dados['data_lancamento'],
                'livro' => $nomeLivro,
            ]);
        
        // Redireciona para pagina principal se tudo for bem sucedido
        return redirect()->route('home')->with('success', 'Livro registrado com sucesso!');
    } catch (Exception $err) {
            // Redireciona para pagina anterior caso aconteça algum erro
            return back()->withInput()->with('Falha ao publicar o livro, por favor tente novamente. Caso o erro persita consulte o web master');
    }
        
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Livro $livro)
    {
        try {
            $livro = Livro::findOrFail($livro->id);
            
            return view('livros.show', ['livro' => $livro]);

        } catch (Exception $err) {
            return back()->with('alert_error', "Erro a carregar o livro, por favor, Consulte o web master.");
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Livro $livro)
    {
        // Retorna a view de edição com os dados actual da Model
        return view('livros.edit', ['livro' => $livro]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LivroRequest $request, Livro $livro)
    {
        try {
            $request->validated(); // valida os dados

            // Retorna nome normalizado pra serem salvos na DB
            $imagem = $this->validarFicheiros($request, 'imagem');
            $nomeDoLivro = $this->validarFicheiros($request, 'livro');

            $livro->update([
                'titulo' => ucwords($request->titulo),
                'categoria' => ucfirst($request->categoria),
                'imagem' => $imagem ? $imagem : 'capa.jpg',
                'descricao' => ucfirst($request->descricao),
                'autor' => ucwords($request->autor),
                'data_lancamento' => $request->data_lancamento,
                'livro' => $nomeDoLivro,
            ]);

            return redirect()->route("livros.show", ['livro' => $livro->id])->with('success', 'Livro atualizado com sucessso');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Falha ao editar o livro, por favor consulte o web master.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Livro $livro)
    {
        try {
            // Excluir um livro do banco de dados
            $livro->delete();

            return redirect()->route('livros.index')->with('success', 'Livro excluido com sucessso');
        } catch (Exception $err) {
            // Caso algum erro ocorra retorna uma pagina atrás com uma msg de erro
            return back()->with('alert_error', 'Falha ao excluir o livro, por favor consulte o web master.');
        }
    }

    public function categorias()
    {
        return view('livros.categorias');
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
        /** Retorna a página anterior caso for enviada uma categoria não existente no sistema */
        if (!in_array(ucfirst($categoria), $categorias)) return back()->with('alert_error', "Categoria $categoria não disponivel");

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

    // Validar o ficheiro e retorna nome unico a ser salvo na DB
    private function validarFicheiros(LivroRequest $request, string $arquivo): string | bool
    {
        if ($request->hasFile($arquivo) && $request->file($arquivo)->isValid()) {
            $extension = $request->file($arquivo)->extension();
            $nomeArquivo = md5($request->file($arquivo)->getClientOriginalName() . strtotime('now')) . "." . $extension;

            if ($arquivo == 'imagem') {
                $request->file($arquivo)->move(public_path('/uploads'), $nomeArquivo);
                return $nomeArquivo;

            } else {
                $request->file($arquivo)->move(public_path('/uploads/livros'), $nomeArquivo);
                return $nomeArquivo;
            }
        }

        return false;
    }

}
