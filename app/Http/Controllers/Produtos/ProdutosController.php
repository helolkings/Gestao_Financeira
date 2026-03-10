<?php

namespace App\Http\Controllers\Produtos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Produto\EditarProdutoRequest;
use App\Http\Requests\Produto\ProdutoRequest;
use App\Models\ProdutoModel;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProdutosController extends Controller
{ 
    public function index()
    {

        $produtos = ProdutoModel::query()->where('removido', false)->get();
        return Inertia::render('produtos/Listar',
            [
                'produtos'=> $produtos,
                 ]);
    }


    public function create(ProdutoRequest $request)
    {
            $produtos = ProdutoModel::query()->create([
                'nome'     => $request->input('nome'),
                'preco'    => $request->input('preco'),
                'id_admin' => auth()->user()->id,
            ]);
            }

    public function update(EditarProdutoRequest $request, mixed $idProduto)
    {
            $produtos = ProdutoModel::query()->where('id', $idProduto)->first();

            $produtos->update([
                'nome'  => $request->input('nome'),
                'preco' => $request->input('preco'),
            ]);
    }

    public function remove($idProduto)
    {
        ProdutoModel::query()->where('id', $idProduto)->update([
            'removido' => true,
        ]);

    }
}