<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Livro;

Route::post('/test-postman', function (Request $request) {
    $dados = $request->all();
    
   /* print_r($dados); */

   
   try {

       Livro::create([
           'titulo' => $dados['titulo'],
           'categoria' => $dados['categoria'],
           'imagem' => $dados['imagem'],
           'data_lancamento' => $dados['data_lancamento']
       ]);
    } catch (Exception $err) {
        die("Error " . $err->getMessage());
    }



   /*  return response()->json([
        'mensagem' => 'Requisição recebida com sucesso!',
        'dados' => $request->all(),
    ]); */


});
