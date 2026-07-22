<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MetodoPago extends Model {
    protected $table='metodos_pago'; protected $primaryKey='id'; public $keyType='string'; public $incrementing=false;
    protected $fillable=['id','nombre','requiere_referencia','estado'];
}
