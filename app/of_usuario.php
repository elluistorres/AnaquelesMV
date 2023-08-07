<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class of_usuario extends Model
{
    protected $table = 'OF_USUARIO';
    protected $fillable = [
        'idUsuario',
        'usuario',
'contrasena',
'tipo',
'modulo',
'activo',
'nombres',
'apellidoPaterno',
'apellidoMaterno',
'perfil',
'correo',
'filial',
'vende',
'encargadoPasillo',
'nombreCompleto',
    ];
}
