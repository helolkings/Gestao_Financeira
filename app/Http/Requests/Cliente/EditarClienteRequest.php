<?php

namespace App\Http\Requests\Cliente;
use App\Http\Requests\Endereco\EnderecoRequest;
use Illuminate\Foundation\Http\FormRequest;

class EditarClienteRequest extends FormRequest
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
            'id_cliente'          => ['required', 'integer', 'exists:tb_cliente,id_cliente'],
            'nome'                 => ['required', 'string'],
            'email'                => ['required', 'email', 'unique:users,email,' . $this->id_cliente . ',id'],
    
               
        ];

        $endereco = (new EnderecoRequest())->rules();

        return array_merge($cliente, $endereco);
    }

    public function messages() {
        $cliente = [
            'required' => 'O campo :attribute e obrigatorio.',
            'integer' => 'O campo :attribute deve ser um número inteiro.',
            'exists'    => 'O campo :attribute não existe.',
            'string'   => 'O campo :attribute deve ser uma string.',
            'email'    => 'O campo :attribute deve ser um email.',
            'unique'   => 'O campo :attribute inválido.',
        ];

        $endereco = (new EnderecoRequest())->messages();

        return array_merge($cliente, $endereco);
    }
}

