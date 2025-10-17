<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LivroRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;  
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:80',
            'categoria' => 'required_if:categoria,!=,null',
            'autor' => 'required|string',
            'descricao' => 'required|min:3',
            'imagem' => 'required_if:imagem,!=,null|image|max:2048|mimes:png,jpg,jpeg',
            'data_lancamento' => 'required_if:data_lancamento,!=,null|date',
            'livro' => 'required_if:livro,!=,null|mimes:pdf'
            
        ];
    }

}
