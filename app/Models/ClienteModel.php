<?php

namespace App\Models;

use Faker\Provider\Base;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClienteModel extends BaseModel
{
   protected $table = 'tb_cliente';
   protected $fillable = [
      'nome',
      'email',
      'id_endereco',
      'id_admin',
      'removido',
   ];
   public function endereco(): BelongsTo
   {
      return  $this->belongsTo(EnderecoModel::class, 'id_endereco', 'id');
   }

   public function admin(): BelongsTo
   {
      return  $this->belongsTo(User::class, 'id_admin', 'id');
   }
}
