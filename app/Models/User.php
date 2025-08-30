<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'apellido',
        'email',
        'password',
        'rol',
        'telefono',
        'url_github',
        'url_linkedin',
        'foto_perfil',
        'comision',
        'legajo_de_alta'
    ];

    protected $hidden = ['password'];
}