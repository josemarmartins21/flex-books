<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        /* $dados = Cliente::all();

       /*  foreach ($dados as $dado) {
            echo "Cliente nª $dado->id com nome " . $dado->nome . '<br>';
        } */

        $cliente_22 = Cliente::find(23);
       /*  $cliente_22->update([
            'nome' => 'josemar Martins'
        ]); */

        /* Cliente::create([
            'nome' => 'Julieta Martins',
            'telefone' => '+244 985247894',
            'email' => 'jurelma@email.com',
            'morada' => 'camama',
        ]); */

        /* $numero = Cliente::chunk(200, function ($clientes) {
            foreach ($clientes as $dado) {
                $dado->morada = 'P.O. Box 259, 744 Dui, Ave';
            }
        });

        echo $numero; */

        return view('clientes.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
}
