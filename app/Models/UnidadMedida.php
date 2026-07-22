<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class UnidadMedida extends Model {
    protected $table='unidades_medida'; protected $primaryKey='id'; public $keyType='string'; public $incrementing=false;
    protected $fillable=['id','nombre','abreviatura'];
}
