<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'proyectos';

    public $timestamps = false;

    protected $guarded = ['id'];
}
