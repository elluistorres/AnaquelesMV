<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class anaquelesmodel extends Model
{
    protected $table = 'ANAQMAP';
  


    protected $fillable = [
        'id',
        'anaquel',
        'colorbase',
        'points', 
        'transform',
        'posx',
        'posy',
    ];
}

