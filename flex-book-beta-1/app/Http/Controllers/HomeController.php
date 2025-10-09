<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $livro_destacado = Livro::buscarDestacado();
        return view('home', [
            'livro_destacado' => $livro_destacado
        ]);
    }
}
