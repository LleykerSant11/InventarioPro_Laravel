<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kardex extends Model
{
    protected $table        = 'kardex';
    protected $primaryKey   = 'id';
    public    $keyType      = 'string';
    public    $incrementing = false;

    protected $fillable = [
        'id', 'producto_id', 'almacen_id', 'usuario_id',
        'tipo_movimiento', 'cantidad', 'saldo_actual', 'motivo', 'fecha'
    ];

    public function producto() { return $this->belongsTo(Producto::class, 'producto_id'); }
    public function almacen()  { return $this->belongsTo(Almacen::class,  'almacen_id'); }
    public function usuario()  { return $this->belongsTo(Usuario::class,  'usuario_id'); }
}
