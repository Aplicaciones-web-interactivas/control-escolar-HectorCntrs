<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Materia;

class Calificacion extends Model
{
    protected $table = 'calificacions';

    protected $fillable = [
        'alumno_id',
        'materia_id',
        'calificacion'
    ];

    public function alumno()
    {
        return $this->belongsTo(User::class, 'alumno_id');
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }
}