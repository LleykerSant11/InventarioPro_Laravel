<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table      = 'usuarios';
    protected $primaryKey = 'id';
    public    $keyType    = 'string';
    public    $incrementing = false;

    protected $fillable = ['id', 'name', 'email', 'password', 'rol', 'estado'];

    protected $hidden = ['password'];
}
