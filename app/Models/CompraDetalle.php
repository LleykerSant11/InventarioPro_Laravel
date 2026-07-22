<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompraDetalle extends Model
{
    protected $table        = 'compra_detalles';
    protected $primaryKey   = 'id';
    public    $keyType      = 'string';
    public    $incrementing = false;

    protected $fillable = ['id','compra_id','producto_id','cantidad','precio_unitario','subtotal'];

    public function producto() { return $this->belongsTo(Producto::class, 'producto_id'); }
}
