<?php

use App\Http\Requests\LivroRequest;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Livro;
use Illuminate\Console\View\Components\Error;

Route::post('/test-postman', function (LivroRequest $request) {
    $request->validated();
    $dados = $request->all();
    
   try {

       Livro::create([
           'titulo' => $dados['titulo'],
           'categoria' => $dados['categoria'],
           'imagem' => $dados['imagem'],
           'descricao' => $dados['descricao'],
           'autor' => $dados['autor'],
           'data_lancamento' => $dados['data_lancamento']
       ]);

       // Retorna json com a mensagem de sucesso
       return response()->json([
            'mensagem' => 'Requisição recebida com sucesso!',
            'dados' => $request->all(),

        ]);

    } catch (Exception $err) {
        /* die("Error " . $err->getMessage()); */
        // Retorna json com a mensagem de erro
        return response()->json([
            'mensagem' => 'Requisição mal sucedida!'
        ]);
    }




   /*  return response()->json([
        'mensagem' => 'Requisição recebida com sucesso!',
        'dados' => $request->all(),
    ]); */


});
