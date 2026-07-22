<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table        = 'productos';
    protected $primaryKey   = 'id';
    public    $keyType      = 'string';
    public    $incrementing = false;

    protected $fillable = [
        'id', 'categoria_id', 'marca_id', 'unidad_medida_id',
        'codigo_sku', 'nombre', 'descripcion', 'imagen_url',
        'precio_compra', 'precio_venta', 'stock_minimo', 'estado'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class, 'marca_id');
    }

    public function stockEnAlmacenes()
    {
        return $this->hasMany(ProductoAlmacen::class, 'producto_id');
    }

    public function getStockTotalAttribute(): int
    {
        return $this->stockEnAlmacenes()->sum('stock');
    }

    public function isLowStock(): bool
    {
        return $this->stock_total <= $this->stock_minimo;
    }
}
