<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisitanteRequest;
use App\Models\Visitante;
use Exception;
use Illuminate\Http\Request;

class VisitanteController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(VisitanteRequest $request)
    {
        // Salvar o email no banco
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
