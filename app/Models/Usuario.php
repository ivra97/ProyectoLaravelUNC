<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';

    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
        'nombre',
        'apellido',
        'email',
        'tipo',
        'descripcion',
    ];

    protected function casts(): array
    {
        return [
            'tipo' => 'integer',
        ];
    }
}
