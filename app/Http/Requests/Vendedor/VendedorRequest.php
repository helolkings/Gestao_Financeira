<?php

namespace App\Http\Requests\Vendedor;

use App\Http\Requests\Endereco\EnderecoRequest;
//use App\Http\Requests\Endereco\EnderecoRequest; 
use Illuminate\Foundation\Http\FormRequest;

class VendedorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

public function prepareForValidation()
{
    $this->merge([
            'cpf' => preg_replace('/\D/', '', $this->cpf),
            'cep' => preg_replace('/\D/', '', $this->cep),

        ]);
}

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $vendedor = [
            'nome'                 => ['required', 'string'],
            'email'                => ['required', 'email', 'unique:users,email'],
            'cpf'                  => ['required', 'max:11'],
            'observacao'          => ['nullable', 'string'],
            'complemento'          => ['nullable', 'string'],
            'comissao'             => ['required', 'numeric'],
               
        ];

        $endereco = (new EnderecoRequest())->rules();

        return array_merge($vendedor, $endereco);
    }

    public function messages() {
        $vendedor = [
            'required' => 'O campo :attribute e obrigatorio.',
            'string'   => 'O campo :attribute deve ser uma string.',
            'email'    => 'O campo :attribute deve ser um email.',
            'max'      => 'O campo :attribute deve ter no maximo :max caracteres.',
            'numeric'  => 'O campo :attribute deve ser um numero.',
            'unique'   => 'O campo :attribute inválido.',
        ];

        $endereco = (new EnderecoRequest())->messages();

        return array_merge($vendedor, $endereco);
    }
}