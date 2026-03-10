<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cliente\ClienteRequest;
use App\Http\Requests\Cliente\EditarClienteRequest;
use App\Models\ClienteModel;
use App\Models\EnderecoModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ClientesController extends Controller
{
    public function index(){
        $clientes = ClienteModel::query()->with('admin')->where('removido', false)->get();
        return Inertia::render('clientes/Listar', [
            'clientes' => $clientes,
        ]);
    }

    public function persistir($idCliente = null){
        if ($idCliente !== null){
            $cliente = ClienteModel::with(['admin', 'endereco'])->where('id', $idCliente)->first();
        } else{
            $cliente = null;
        }
        return Inertia::render('clientes/Persistir', [
            'cliente' => $cliente,
            'idCliente' => $idCliente,

        ]);
    }
    public function create(ClienteRequest $request)
    { 
    
        $conn =\DB::connection();
        try{
            $conn->beginTransaction();
        
         $endereco = EnderecoModel::query()->create([
            'cep' => $request->cep,
            'rua' => $request->rua,
            'numero' => $request->numero,
            'complemento' => $request->complemento,
            'bairro' => $request->bairro,
            'cidade' => $request->cidade,
            'estado' => $request->estado,
        ]);
        $cliente = ClienteModel::query()->create([
            'nome'   => $request->nome,
            'email'   => $request->email,
            'id_endereco'   => $endereco->id,
            'id_admin'   => auth()->user()->id,
        ]);

        $conn->commit();
         return redirect()->route('clientes.listar')->with('success', 'Cliente criado com sucesso.');
    } catch (\Exception $e){
        dd($e);
        $conn->rollBack();
    }
}
        public function update(EditarClienteRequest $request, $idCliente)
    {
    
        $conn = DB::connection();

        try {
            $conn->beginTransaction();
            $clientes = ClienteModel::query()->where('id_cliente', $idCliente)->first();
            $clientes->user()->update([
                'name' => $request->nome,
                'email' => $request->email,
            ]);

            $cliente->endereco->update([
                'cep'         => $request->cep,
                'rua'         => $request->rua,
                'numero'      => $request->numero,
                'complemento' => $request->complemento,
                'bairro'      => $request->bairro,
                'cidade'      => $request->cidade,
                'estado'      => $request->estado,
            ]);

            $cliente->update([
                'comissao' => $request->comissao,
                'cpf' => $request->cpf,
                'observacao' => $request->observacao,

            ]);

            $conn->commit();
            return redirect()->route('clientes.listar')->with('success', 'Cliente editado com sucesso.');
        } catch (\Exception $e) {
            $conn->rollBack();
            dd($e);
        }
    }
    public function remove($idCliente)
    {
        $cliente = ClienteModel::query()->where('id_cliente', $idCliente)->first();
        $cliente->update([
            'removido' => true,
        ]);
    
    }
}

