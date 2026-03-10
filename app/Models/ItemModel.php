<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemModel extends Model
{
    protected $table = 'tb_item';
    protected $fillable = [
        'id_venda',
        'id_produto',
        'preco',
        'id_admin',
        'removido',

    ];
}
