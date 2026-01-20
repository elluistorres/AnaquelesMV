<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class anaqueles8020model extends Model
{
    // app/anaqueles8020model.php: tabla usada para calculo 80/20 y acomodo estrategico, base para reportes y exportaciones
    protected $table = 'ANAQUELES8020';
  
    protected $fillable = [
        'LOCALIZ',
        'totalvenanaquel',
        'porcentaje', 
        'acumulado',
        'ABCANAQUEL'
    ];
}
