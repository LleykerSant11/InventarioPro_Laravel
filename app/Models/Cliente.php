<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table        = 'clientes';
    protected $primaryKey   = 'id';
    public    $keyType      = 'string';
    public    $incrementing = false;

    protected $fillable = ['id','tipo_documento','numero_documento','nombre_razon_social','direccion','telefono','email'];

    public function ventas() { return $this->hasMany(Venta::class, 'cliente_id'); }
}
