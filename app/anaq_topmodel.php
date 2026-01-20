<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class anaq_topmodel extends Model
{
    // app/anaq_topmodel.php: modelo para consultar los tops de productos mas vendidos por periodo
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
