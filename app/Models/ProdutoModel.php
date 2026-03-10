<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdutoModel extends BaseModel
{
    protected $table = 'tb_produto';
    protected $fillable = [
        'nome',
        'preco',
        'id_admin',
        'removido',

    ];
}
