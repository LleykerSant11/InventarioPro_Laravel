<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Lote extends Model {
    protected $table='lotes'; protected $primaryKey='id'; public $keyType='string'; public $incrementing=false;
    protected $fillable=['id','producto_id','codigo_lote','fecha_fabricacion','fecha_vencimiento','stock_inicial','stock_actual','estado'];
    public function producto() { return $this->belongsTo(Producto::class,'producto_id'); }
}
