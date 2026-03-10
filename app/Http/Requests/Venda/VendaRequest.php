<?php

namespace App\Http\Requests\Vendas;

use Illuminate\Foundation\Http\FormRequest;

class VendaRequest extends FormRequest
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
            'data'                  => ['required', 'date'],
            'id_cliente'            => ['required', 'exists:tb_cliente,id'],
            'itens'                 => ['require', 'array', 'min:1'],
            'itens.*.id_produto'    => ['required', 'exists:tb_produto,id'],
            'itens.*.quantidade'    => ['require', 'integer', 'min:1'],
            'itens.*.valor'         => ['require', 'numeric', 'min:0'],

        ];
    }
    public function messages()
    {
        return [
            'required'   => 'attribute e obrigatorio',
            'date'       => 'attribute deve ser uma data',
            'exists'     => 'attribute deve ser uma exists',
            'array'      => 'attribute deve ser um array',
            'min'        => 'attribute deve ter no minimo :min',
            'integer'    => 'attribute deve ser numerico',
            'numeric'    => 'attribute deve ser um numero',
            

        ];
    }
}
