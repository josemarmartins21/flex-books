<?php

namespace App\Http\Controllers;

use App\helpers\ValidarArquivo;
use App\helpers\ValidarImagem;
use App\helpers\ValidarPDF;
use App\Http\Requests\LivroRequest;
use App\Models\Livro;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\helpers\Validar;
use App\Models\User;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class LivroController extends Controller
{
    private readonly Livro $livro; 
    private readonly LivroRequest $request;
    public function __construct()
    {
        $this->livro = new Livro();
        $this->request = new LivroRequest;
    }

    /**
     * Display a listing of the resource.       
     */
    public function index(Request $request)
    {
        $livros = Livro::orderByDesc('id')->where('user_id', $request->user()->id)->paginate(5);
        
        $livros = Livro::when(
            $request->filled('titulo'),
            fn($query) => 
            $query->whereLike('titulo', "%" . $request->titulo . "%")
        )->orderByDesc('id')->where('user_id', $request->user()->id)->paginate(5)->withQueryString();

       
        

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
           // $request->validated();
            $dados = $request->all();
            
            $nomeImagem = Validar::validarArquivos(new ValidarImagem, $request);
            $nomeLivro = Validar::validarArquivos(new ValidarPDF, $request);
            
            $livro = Livro::create([
                'titulo' => ucwords($dados['titulo']),
                'categoria' => ucfirst($dados['categoria']),
                'imagem' => $nomeImagem ? $nomeImagem : 'capa.jpg',
                'descricao' => ucfirst($dados['descricao']),
                'autor' => ucwords($dados['autor']),
                'data_lancamento' => $dados['data_lancamento'],
                'livro' => $nomeLivro,
                'user_id' => $request->user()->id,
            ]);

        // Redireciona para pagina principal se tudo for bem sucedido
        return redirect()->route('livros.show', ['livro' => $livro->id]);
    } catch (Exception $err) {
            // Redireciona para pagina anterior caso aconteça algum erro
            return back()->withInput()->with('alert_error',$err->getMessage());
    }
        
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Livro $livro)
    {
        try {
            $livro = Livro::findOrFail($livro->id);
            $bookOwner = $livro->user;
            
            return view('livros.show', ['livro' => $livro, 'bookOwner' => $bookOwner->toArray()]);

        } catch (Exception $err) {
            return back()->with('alert_error', "Erro a carregar o livro, por favor, Consulte o web master.");
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Livro $livro)
    {
        if (!$this->eDono($livro)) return redirect()->route('home');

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
            $nomeLivro = Validar::validarArquivos(new ValidarPDF, $request);
            $nomeImagem = Validar::validarArquivos(new ValidarImagem, $request);

            $livro->update([
                'titulo' => ucwords($request->titulo),
                'categoria' => ucfirst($request->categoria),
                'imagem' => $nomeImagem ? $nomeImagem : 'capa.jpg',
                'descricao' => ucfirst($request->descricao),
                'autor' => ucwords($request->autor),
                'data_lancamento' => $request->data_lancamento,
                'livro' => $nomeLivro ? $nomeLivro : $livro->livro,
            ]);

            return redirect()->route("livros.show", ['livro' => $livro->id]);
        } catch (Exception $e) {
            return back()->withInput()->with('alert_error', $e->getMessage());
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

    public function dashboard()
    {
        return view('livros.index');
    }
    /**
     * Verifica se o usuário é dono de um determinado livro.
     * Esta função é util para casos em que um usuário tenta acessa
     * um livro que não foi ele que publicou.
     * @return [type]
     * @author <josemar21@outlook.pt>
     * @var Livro
     */
    public function eDono(Livro $livro)
    {
        $user = FacadesAuth::user();
        
        if ($livro->user_id === $user->id) {
            return true;
        }   
        return false; 
    }


}
