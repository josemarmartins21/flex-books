<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Livro extends Model
{
    protected $fillable = [
        'titulo',
        'categoria',
        'data_lancamento',
        'imagem',
        'autor',
        'descricao',
        'livro'
    ];

    protected $casts = [
        'data_lancamento' => 'datetime'
    ];

    protected $guarded = [];


    /**
     * Buscar livros por categoria
     * 
     * @author Josimar Matins
     * @param string $categoria
     * @return void
     */
    public static function buscarCategoria(string $categoria) {
        return DB::select("SELECT id, titulo, imagem FROM livros WHERE categoria = ?", [$categoria]);
    }

    // Buscar o livro que está em destaque
    public static function buscarDestacado() {
        return DB::select('SELECT titulo, autor FROM livros WHERE titulo = ? LIMIT 1', ['a vida é extremamente dura ']);
    }
}
