<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Grupo;
use App\Models\Materia;

class Horario extends Model
{
    protected $table = 'horarios';

    protected $fillable = [
        'grupo_id',
        'materia_id',
        'maestro_id',
        'dia',
        'hora_inicio',
        'hora_fin'
    ];

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }

    public function maestro()
    {
        return $this->belongsTo(User::class, 'maestro_id');
    }
}