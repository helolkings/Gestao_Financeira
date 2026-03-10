<?php

use App\Http\Controllers\Clientes\ClientesController;
use App\Http\Controllers\Produtos\ProdutosController;
use App\Http\Controllers\Vendas\VendasController;
use App\Http\Controllers\Vendedores\VendedoresController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::prefix('/vendedores')->middleware('role:admin')->group(function () {
    Route::get('/', [VendedoresController::class, 'index'])->name('vendedores.listar');
    Route::get('/persistir/{id?}', [VendedoresController::class, 'persistir'])->name('vendedores.persistir');
    Route::post('/create', [VendedoresController::class, 'create'])->name('vendedores.create');
    
    Route::put('/update/{idVendedor}', [VendedoresController::class, 'update'])->name('vendedores.update');
    Route::delete('/remove/{idVendedor}', [VendedoresController::class, 'remove'])->name('vendedores.remove');

});

Route::prefix('/clientes')->middleware('role:admin')->group(function () { 
    Route::get('/', [ClientesController::class, 'index'])->name('clientes.listar'); 
    Route::get('/persistir', [ClientesController::class, 'persistir'])->name('clientes.persistir'); 
    Route::post('/create', [ClientesController::class, 'create'])->name('clientes.create'); 
    
    Route::put('/update/{idCliente}', [ClientesController::class, 'update'])->name('clientes.update'); 
    Route::delete('/remove/{idCliente}', [ClientesController::class, 'remove'])->name('clientes.remove'); 

    });

Route::prefix('/vendas')->group(function () {
    Route::get('/', [VendasController::class, 'index'])->name('vendas.listar');
    Route::get('/persistir', [VendasController::class, 'persistir'])->name('vendas.persistir');
    Route::post('/create', [VendasController::class, 'create'])->name('vendas.create');

    Route::put('/update/{idVenda}', [VendasController::class, 'update'])->name('vendas.update');
    Route::delete('/remove/{idVenda}', [VendasController::class, 'remove'])->name('vendas.remove');
    Route::delete('/remove-item/{idItem}', [VendasController::class, 'removerItem'])->name('vendas.removerItem');
    Route::get('/excel/{idVenda}', [VendasController::class, 'export'])->name('vendas.export');
    Route::get('/pdf/{idVenda}', [VendasController::class, 'exportPdf'])->name('vendas.exportPdf');


});

Route::prefix('/produtos')->middleware('role:admin')->group(function () {
    Route::get('/', [ProdutosController::class, 'index'])->name('produtos.listar');

    Route::post('/create', [ProdutosController::class, 'create'])->name('produtos.create');
    Route::put('/update/{idProduto}', [ProdutosController::class, 'update'])->name('produtos.update');
    Route::delete('/remove/{idProduto}', [ProdutosController::class, 'remove'])->name('produtos.remove');
});




require __DIR__ . '/settings.php';
