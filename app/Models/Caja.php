<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Caja extends Model {
    protected $table='cajas'; protected $primaryKey='id'; public $keyType='string'; public $incrementing=false;
    protected $fillable=['id','usuario_id','monto_apertura','monto_cierre','fecha_apertura','fecha_cierre','estado'];
    public function usuario() { return $this->belongsTo(Usuario::class,'usuario_id'); }
    public function pagos()   { return $this->hasMany(Pago::class,'caja_id'); }
}
