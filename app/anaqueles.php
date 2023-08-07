<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class anaqueles extends Model
{
    protected $table = 'totalvenanaquel';

    protected $fillable = [
        'anaquel',
        'totalvendido',
        'colorbase',
        'points',
    ];
    
}
