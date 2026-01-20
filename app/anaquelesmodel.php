<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class anaquelesmodel extends Model
{
    // app/anaquelesmodel.php: importa formas SVG y coordenadas de anaqueles para generar el mapa dinamico de tienda
    protected $table = 'ANAQMAP';
  
    protected $fillable = [
        'id',
        'anaquel',
        'colorbase',
        'points', 
        'transform',
        'posx',
        'posy'
    ];
}

