<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table        = 'proveedores';
    protected $primaryKey   = 'id';
    public    $keyType      = 'string';
    public    $incrementing = false;

    protected $fillable = [
        'id', 'tipo_documento', 'numero_documento',
        'razon_social', 'direccion', 'telefono', 'email', 'estado'
    ];
}
