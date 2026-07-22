<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pago extends Model {
    protected $table='pagos'; protected $primaryKey='id'; public $keyType='string'; public $incrementing=false;
    protected $fillable=['id','venta_id','caja_id','metodo_pago_id','monto','referencia'];
    public function venta()      { return $this->belongsTo(Venta::class,'venta_id'); }
    public function metodoPago() { return $this->belongsTo(MetodoPago::class,'metodo_pago_id'); }
}
