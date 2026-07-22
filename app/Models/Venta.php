<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table        = 'ventas';
    protected $primaryKey   = 'id';
    public    $keyType      = 'string';
    public    $incrementing = false;

    protected $fillable = [
        'id','cliente_id','usuario_id','tipo_comprobante',
        'serie_comprobante','numero_comprobante','impuesto','total','estado','fecha_venta'
    ];

    public function cliente()  { return $this->belongsTo(Cliente::class, 'cliente_id'); }
    public function usuario()  { return $this->belongsTo(Usuario::class, 'usuario_id'); }
    public function detalles() { return $this->hasMany(VentaDetalle::class, 'venta_id'); }
    public function pagos()    { return $this->hasMany(Pago::class, 'venta_id'); }
}
