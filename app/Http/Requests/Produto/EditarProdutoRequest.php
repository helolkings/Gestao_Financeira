<?php

namespace App\Http\Requests\Produto;

use Illuminate\Foundation\Http\FormRequest;

class EditarProdutoRequest extends FormRequest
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
            'id'     => ['required', 'integer', 'exists:tb_produto,id'],
            'nome'   => ['required', 'string', 'max:255'],
            'preco'  => ['require', 'numeric', 'min:0'],

        ];
    }
    public function messages()
    {
        return [
            'exists'     => 'attribute deve ser uma exists',
            'integer'    => 'attribute deve ser um número inteiro',
            'required'   => 'attribute e obrigatorio',
            'string'     => 'attribute deve ser uma string',
            'max'        => 'attribute deve ter no maximo :max',
            'numeric'    => 'attribute deve ser um numero',
            'min'        => 'attribute deve ter no minimo :min',

        ];
    }
}
