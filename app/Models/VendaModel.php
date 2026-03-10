<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendaModel extends Model
{
    protected $table = 'tb_venda';

    protected $fillable = [
        'data',
        'id_cliente',
        'id_vendedor',
        'id_admin',
        'removido',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(ClienteModel::class, 'id_cliente');
    }

    public function vendedor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_vendedor');
    }

    public function itens()
    {
        return $this->hasMany(ItemModel::class, 'id_venda');
    }
}
