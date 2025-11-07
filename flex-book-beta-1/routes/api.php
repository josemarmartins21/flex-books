<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/test-postman', function (Request $request) {
    return response()->json([
        'mensagem' => 'Funcionou via API!',
        'dados' => $request->all(),
    ]);
});


