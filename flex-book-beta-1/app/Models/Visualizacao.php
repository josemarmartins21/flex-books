<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Visualizacao extends Model
{
    protected $table = 'livro_user';
    
    /**
     * Verifica se o utilizador já o livro para apenas ser incrementado
     * +1 view no campos views e não voltar a criar um relacionamento com o livro
     * já visto.
     * @param int $user_id
     * @param int $livro_id
     * 
     * @return array
     */
    public static function viu(int $user_id, int $livro_id): array
    {
        return DB::select("SELECT * FROM livro_user WHERE livro_id = ? AND user_id = ?", [$livro_id, $user_id]);
    }
    /**
     * Incrementa +1 view ao campo view de um determinado livro.
     * @param int $user_id
     * @param int $livro_id
     * 
     * @return void
     */
    public static function incrementar(int $user_id, int $livro_id): void
    {
        DB::Update("UPDATE livro_user SET views = views + 1 WHERE livro_id = ? AND user_id = ?", [$livro_id, $user_id]);
    }
}
