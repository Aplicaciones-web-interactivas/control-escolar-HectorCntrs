<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class grupo extends Model
{
    protected $table = 'grupos';

    protected $fillable = [
        'nombre_grupo',
        'grado'
    ];

    public function horarios()
    {
        return $this->hasMany(Horario::class, 'grupo_id');
    }
}