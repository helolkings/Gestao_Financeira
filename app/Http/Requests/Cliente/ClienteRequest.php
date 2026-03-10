<?php

namespace App\Http\Requests\Cliente;

use App\Http\Requests\Endereco\EnderecoRequest;
use Illuminate\Foundation\Http\FormRequest;

class ClienteRequest extends FormRequest  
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
       
        $cliente = [
            'nome'                  => ['required', 'string'],
            'email'                 => ['required', 'email', 'unique:tb_cliente,email'],
            
        ];

        $endereco =(new EnderecoRequest())->rules();
        return array_merge($cliente, $endereco);
    }
     public function messages()
    {
        return [
            'required'   => 'attribute e obrigatorio',
            'string'     => 'attribute deve ser uma string',
            'email'      => 'attribute deve ser um email',
            'max'        => 'attribute deve ter no max :max caracteres',
            'unique'     => 'o campo :atribute já existe',
        ];

        $endereco =(new EnderecoRequest())->messages();
        return array_merge($cliente, $endereco);
}
}
