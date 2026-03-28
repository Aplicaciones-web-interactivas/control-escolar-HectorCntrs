<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Calificacion;
use App\Models\Materia;
use App\Models\User;

class CalificacionController extends Controller
{
    public function index()
    {
        $calificaciones = Calificacion::with(['alumno', 'materia'])->get();
        $alumnos = User::where('rol', 'alumno')->get();
        $materias = Materia::all();

        return view('calificaciones', compact('calificaciones', 'alumnos', 'materias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alumno_id' => 'required',
            'materia_id' => 'required',
            'calificacion' => 'required'
        ]);

        Calificacion::create([
            'alumno_id' => $request->alumno_id,
            'materia_id' => $request->materia_id,
            'calificacion' => $request->calificacion
        ]);

        return redirect('/calificaciones')->with('success', 'Calificación guardada correctamente');
    }
}