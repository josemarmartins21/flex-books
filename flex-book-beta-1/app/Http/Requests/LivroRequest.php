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
            'titulo' => 'required|string|max:30',
            'categoria' => 'required',
            'autor' => 'required|string',
            'descricao' => 'required|min:3',
            'imagem' => 'required|image|max:2048|mimes:png,jpg,jpeg',
            'data_lancamento' => 'required|date',
            'livro' => 'required|mimes:pdf'
            
        ];
    }

    public function messages(): array {
        return [
            'titulo.required' => 'O titulo é obrigatório',
            'titulo.string' =>'O titulo conter letras',
            'descricao.min' => 'No minimo a descricao deve ter :min caracteres',
            'descricao.required' => 'A descrição é obrigatória',
            'image.mimes' => 'Só são permitidas imagens png, jpg e jpeg',
            'categoria.required' => 'O campo categoria é obrigatório',
            'descricao.min' => 'A descrição deve ter pelo menos :min caracteres',
            'imagem.required' => 'É obrigatório enviar a capa do livro',
            'autor.required' => 'O campo autor é obrigatório',
            'data_lancamento.required' => 'A data de lançamento do livro deve ser preenchida', 
            'livro.required' => 'É obrigatorio fazer o upload do livro',
            'livro.mimes' => 'O livro tem que ser do tipo :mimes',
        ];
    }
}
