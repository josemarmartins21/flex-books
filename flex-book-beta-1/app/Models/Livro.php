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
        'livro',
        'user_id',
        'categoria_id',
    ];

    protected $casts = [
        'data_lancamento' => 'datetime'
    ];

    protected $guarded = [];

    // Buscar o livro que está em destaque
    public static function buscarDestacado() {
        return DB::select('SELECT titulo, autor FROM livros WHERE titulo = ? LIMIT 1', ['a vida é extremamente dura ']);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function livroCategoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
