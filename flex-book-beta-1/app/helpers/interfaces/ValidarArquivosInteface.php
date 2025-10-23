<?php

namespace App\helpers\interfaces;
use App\Http\Requests\LivroRequest;


interface ValidarArquivosInteface {
    public static function validarArquivo(LivroRequest $livroRequest);
}