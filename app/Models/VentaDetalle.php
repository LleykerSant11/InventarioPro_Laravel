<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentaDetalle extends Model
{
    protected $table        = 'venta_detalles';
    protected $primaryKey   = 'id';
    public    $keyType      = 'string';
    public    $incrementing = false;

    protected $fillable = ['id','venta_id','producto_id','cantidad','precio_unitario','descuento','subtotal'];

    public function producto() { return $this->belongsTo(Producto::class, 'producto_id'); }
    public function venta()    { return $this->belongsTo(Venta::class, 'venta_id'); }
}
