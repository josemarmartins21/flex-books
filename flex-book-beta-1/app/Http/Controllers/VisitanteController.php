<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisitanteRequest;
use App\Models\Visitante;
use Exception;
use Illuminate\Http\Request;

class VisitanteController extends Controller
{   // Salvar o email no banco
    public function store(VisitanteRequest $request)
    {
        try {

            $request->validated();

            Visitante::create([
                'email' => $request->input('email')
            ]);

            return redirect()->route('home')->with('sucesso', 'Email, enviado com sucesso!');
        } catch (Exception $err) {
            return back()->withInput()->with('error', 'Email, não enviado');
        }
    }
}
