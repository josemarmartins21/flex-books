<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Livro extends Model
{
    public static function buscarDestacado() {
        return DB::select('SELECT titulo FROM livros WHERE titulo = ?', ['a vida é extremamente dura']);
    }
}
