<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Livro extends Model
{
    protected $fillable = [
        'titulo',
        'categoria',
        'data_lancamento',
        'imagem',
    ];


    public static function buscarCategoria(string $categoria) {
        return DB::select("SELECT * FROM livros WHERE categoria = ?", [$categoria]);
    }

    public static function buscarDestacado() {
        return DB::select('SELECT titulo, autor FROM livros WHERE titulo = ?', ['a vida é extremamente dura']);
    }
}
