<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table        = 'compras';
    protected $primaryKey   = 'id';
    public    $keyType      = 'string';
    public    $incrementing = false;

    protected $fillable = [
        'id','proveedor_id','usuario_id','tipo_comprobante',
        'serie_comprobante','numero_comprobante','impuesto','total','estado','fecha_compra'
    ];

    public function proveedor() { return $this->belongsTo(Proveedor::class, 'proveedor_id'); }
    public function usuario()   { return $this->belongsTo(Usuario::class, 'usuario_id'); }
    public function detalles()  { return $this->hasMany(CompraDetalle::class, 'compra_id'); }
}
