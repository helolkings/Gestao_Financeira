<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class VendedorModel extends BaseModel


{
    protected $table = 'tb_vendedor';
    protected $primaryKey = 'id_vendedor';
    protected $fillable = [
    'id_vendedor',
    'comissao',
    'cpf',
    'observacao',
    'id_endereco',
    'id_admin',
    'removido',
];

public function endereco(): BelongsTo
{
    return  $this->belongsTo(EnderecoModel::class, 'id_endereco', 'id');
}
public function user(): BelongsTo
{
    return  $this->belongsTo(User::class, 'id_vendedor', 'id');
}
public function admin(): BelongsTo
{
    return  $this->belongsTo(User::class, 'id_admin', 'id');
}

}
