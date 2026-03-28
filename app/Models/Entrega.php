<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Entrega extends Model
{
    protected $table = 'entregas';

    protected $fillable = [
        'tarea_id',
        'alumno_id',
        'archivo',
        'fecha_subida'
    ];

    public function tarea()
    {
        return $this->belongsTo(Tarea::class, 'tarea_id');
    }

    public function alumno()
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }
}