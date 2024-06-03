<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class anaq_topmodel extends Model
{
    protected $table = 'ANAQ_TOPPRODUCTOS';
  
    protected $fillable = [
        'CODIGO',
        'DESCRIPCION',
        'VECES', 
        'CANTIDAD',
        'TOTALDINERO',
        'COSTO',
        'TOTALUTILIDAD',
        'PORCENTAJE',
        'PERIODO'
    ];
}
