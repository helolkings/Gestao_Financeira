<?php

namespace App\Http\Controllers\Vendas;

use App\Exports\VendaExport;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Venda\CriarVendaRequest;
use App\Http\Requests\Venda\EditarVendaRequest;
use App\Models\ClienteModel;
use App\Models\ItemModel;
use App\Models\ProdutoModel;
use App\Models\VendaModel;
use App\Models\VendedorModel;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Dompdf\Dompdf;

use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;

class VendasController extends Controller
{
    public function index()
    {

        $vendedores = VendedorModel::query()->with('user')->where('removido', false)->get();

        $clientes = ClienteModel::query()->where('removido', false)->get();

        $vendas = VendaModel::query()->with(['cliente', 'vendedor', 'itens'])
                            ->where('removido', false)
                            ->when(auth()->user()->parent_user_id, function ($query) {
                                $query->where('id_vendedor', auth()->user()->id);
                            })->get();

        return Inertia::render('vendas/Listar',
            [
                'vendas'     => $vendas,
                'vendedores' => $vendedores,
                'clientes'   => $clientes,
            ]);

    }

    public function persistir($idVenda = null)
    {
        $produtos = ProdutoModel::query()->where('removido', false)->get();
        $clientes = ClienteModel::query()->where('removido', false)->get();

        $venda = VendaModel::query()->with(['itens.produto'])->where('id', $idVenda)->first();
        return Inertia::render('vendas/Persistir',
            [
                'clientes' => $clientes,
                'produtos' => $produtos,
                'venda'    => $venda ?? null,
            ]);
    }

    public function create(VendaRequest $request)
    {
        $conn = \DB::connection();

        try {
            $conn->beginTransaction();
            $idAdmin = auth()->user()->parent_user_id ?? auth()->user()->id;
            $venda   = VendaModel::query()->create([
                'data'        => $request->data_venda,
                'id_cliente'  => $request->id_cliente,
                'id_vendedor' => auth()->user()->id,
                'id_admin'    => $idAdmin,
            ]);

            foreach ($request->itens as $item) {
                ItemModel::query()->create([
                    'id_venda'   => $venda->id,
                    'id_produto' => $item['id_produto'],
                    'valor'      => $item['valor'],
                    'quantidade' => $item['quantidade'],
                    'id_admin'   => $idAdmin,

                ]);
            }

            $conn->commit();
            return redirect()->route('vendas.listar');

        } catch (\Exception $e) {
            $conn->rollBack();
            dd($e);
        }
    }

    public function update(EditarVendaRequest $request, mixed $idVenda)
    {
        $conn = \DB::connection();
        try {
            $conn->beginTransaction();

            $venda = VendaModel::query()->where('id', $idVenda)->first();

            $venda->update([
                'data'       => $request->data_venda,
                'id_cliente' => $request->id_cliente,
            ]);

            foreach ($request->itens as $item) {
                if (!empty($item['id'])) {
                    $itemVez = ItemModel::query()->where('id', $item['id'])->first();
                    $itemVez->update([
                        'id_produto' => $item['id_produto'],
                        'valor'      => $item['valor'],
                        'quantidade' => $item['quantidade'],

                    ]);
                } else {
                    ItemModel::query()->create([
                        'id_venda'   => $idVenda,
                        'id_produto' => $item['id_produto'],
                        'valor'      => $item['valor'],
                        'quantidade' => $item['quantidade'],
                        'id_admin'   => auth()->user()->parent_user_id ?? auth()->user()->id,

                    ]);
                }
            }

            $conn->commit();
            return redirect()->route('vendas.listar');

        } catch (\Exception $e) {
            $conn->rollBack();
            dd($e);
        }
    }

    public function remove($idVenda)
    {
        $venda = VendaModel::query()->where('id', $idVenda)->first();
        $venda->update([
            'removido' => true,
        ]);

    }

    public function removerItem($idItem)
    {
        $item    = ItemModel::query()->where('id', $idItem)->first();
        $idVenda = $item->id_venda;
        $item->delete();
        return redirect()->route('vendas.persistir', $idVenda);
    }

    public function export($idVenda) {
        {
            return Excel::download(new VendaExport($idVenda), 'vendas.xlsx');
        }
    }

    public function exportPdf($idItem) {
        $venda = VendaModel::with(['itens.produto', 'cliente', 'vendedor'])->find($idItem);

        $dompdf = new Dompdf();
        $dompdf->LoadHtml(view('exports.venda', [
            'venda' => $venda,
        ]));

        $dompdf->setPaper('A4', 'landscape');

        $dompdf->render();

        return $dompdf->stream();
    }
}