<?php
namespace App\helpers;
use App\helpers\interfaces\ValidarArquivosInteface;
use App\Http\Requests\LivroRequest;

class Validar {
    
    public static function validarArquivos(ValidarArquivosInteface $validador, LivroRequest $requestFile) {
        return $validador->validarArquivo($requestFile);
    }
}