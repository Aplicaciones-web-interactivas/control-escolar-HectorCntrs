<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $table = 'tareas';

    protected $fillable = [
        'maestro_id',
        'grupo_id',
        'titulo',
        'descripcion',
        'fecha_entrega'
    ];

    public function maestro()
    {
        return $this->belongsTo(User::class, 'maestro_id');
    }

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    public function entregas()
    {
        return $this->hasMany(Entrega::class, 'tarea_id');
    }
}