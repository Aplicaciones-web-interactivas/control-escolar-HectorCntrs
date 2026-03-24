<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Calificacion;

class CalificacionController extends Controller
{
    public function index()
    {
        $calificaciones = Calificacion::with(['alumno', 'materia'])->get();
        return response()->json($calificaciones);
    }

    public function store(Request $request)
    {
        $request->validate([
            'alumno_id' => 'required',
            'materia_id' => 'required',
            'calificacion' => 'required'
        ]);

        $calificacion = Calificacion::create([
            'alumno_id' => $request->alumno_id,
            'materia_id' => $request->materia_id,
            'calificacion' => $request->calificacion
        ]);

        return response()->json([
            'data' => $calificacion
        ]);
    }
}