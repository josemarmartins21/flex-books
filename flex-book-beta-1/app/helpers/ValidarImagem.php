<?php
namespace App\helpers;
use App\helpers\interfaces\ValidarArquivosInteface;
use App\Http\Requests\LivroRequest;

class ValidarImagem implements ValidarArquivosInteface {

    /** Recebe a classe, o request e o nome do arquivo e formata o nome a ser salvo na DB. Retorna false se o ficheiro não for válido. */
    public static function validarArquivo(LivroRequest $request): string | bool {
        
        if ($request->file('imagem') === null) return false;
        if (!$request->hasFile('imagem') && !$request->file('imagem')->isValid()) return false;
        
        $requestFile = $request->imagem;
        $extension = $requestFile->extension();
        $newName = md5($requestFile->getClientOriginalName() . strtotime('now')) . "." .$extension;

        $requestFile->move(public_path('/uploads'), $newName);

        return $newName;
    }
}