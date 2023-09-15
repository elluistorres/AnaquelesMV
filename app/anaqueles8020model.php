<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class anaqueles8020model extends Model
{
    protected $table = 'ANAQUELES8020';
  
    protected $fillable = [
        'LOCALIZ',
        'totalvenanaquel',
        'porcentaje', 
        'acumulado',
        'ABCANAQUEL'
    ];
}
