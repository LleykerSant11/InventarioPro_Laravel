<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Almacen extends Model {
    protected $table='almacenes'; protected $primaryKey='id'; public $keyType='string'; public $incrementing=false;
    protected $fillable=['id','nombre','direccion','estado'];
}
