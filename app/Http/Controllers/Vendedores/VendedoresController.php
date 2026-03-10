<?php

namespace App\Http\Controllers\Vendedores;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vendedor\EditarVendedorRequest;
use App\Http\Requests\Vendedor\VendedorRequest;
use App\Models\EnderecoModel;
use App\Models\User;
use App\Models\VendedorModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Inertia\Inertia;



class VendedoresController extends Controller
{


    public function index()
    {
        $vendedores = VendedorModel::query()->with('user')->where('removido', false)->get();

        return Inertia::render('vendedores/Listar', [
            'vendedores' => $vendedores,
        ]);
    }

    public function persistir($idVendedor = null)
    {
        if ($idVendedor !== null) {
            $vendedor = VendedorModel::with(['user', 'endereco'])->where('id_vendedor', $idVendedor)->first();
        }
        return Inertia::render('vendedores/Persistir', [
            'idVendedor' => $idVendedor,
            'vendedor' => $vendedor ?? null,
        ]);
    }
    public function create(VendedorRequest $request)
    {
        $conn = DB::connection();

        try {
            $conn->beginTransaction();
            $emailAntesArroba = explode('@', $request->email)[0];
            $user = User::query()->create([
                'name' => $request->nome,
                'email' => $request->email,
                'password' => password_hash($emailAntesArroba, PASSWORD_DEFAULT),
                'parent_user_id' => auth()->user()->id,

            ]);

            $user-> addRole('vendedor');
            $endereco = EnderecoModel::query()->create([
                'cep' => $request->cep,
                'rua' => $request->rua,
                'numero' => $request->numero,
                'complemento' => $request->complemento,
                'bairro' => $request->bairro,
                'cidade' => $request->cidade,
                'estado' => $request->estado,
            ]);

            $vendedor = VendedorModel::query()->create([
                'id_vendedor' => $user->id,
                'comissao' => $request->comissao,
                'cpf' => $request->cpf,
                'id_endereco' => $endereco->id,
                'id_admin' => auth()->user()->id,
                'email' => $request->email,

            ]);


            $conn->commit();
            return redirect()->route('vendedores.listar')->with('success', 'Vendedor criado com sucesso.');
        } catch (\Exception $e) {
            $conn->rollBack();
            dd($e);
        }
    }
    public function update(EditarVendedorRequest $request, $idVendedor)
    {
        $conn = DB::connection();

        try {
            $conn->beginTransaction();
            $vendedor = VendedorModel::query()->where('id_vendedor', $idVendedor)->first();
            $vendedor->user()->update([
                'name' => $request->nome,
                'email' => $request->email,
            ]);

            $vendedor->endereco->update([
                'cep'         => $request->cep,
                'rua'         => $request->rua,
                'numero'      => $request->numero,
                'complemento' => $request->complemento,
                'bairro'      => $request->bairro,
                'cidade'      => $request->cidade,
                'estado'      => $request->estado,
            ]);

            $vendedor->update([
                'comissao' => $request->comissao,
                'cpf' => $request->cpf,
                'observacao' => $request->observacao,

            ]);

            $conn->commit();
            return redirect()->route('vendedores.listar')->with('success', 'Vendedor editado com sucesso.');
        } catch (\Exception $e) {
            $conn->rollBack();
            dd($e);
        }
    }
    public function remove($idVendedor)
    {
        $vendedor = VendedorModel::query()->where('id_vendedor', $idVendedor)->first();
        $vendedor->update([
            'removido' => true,
        ]);
    
    }
}
