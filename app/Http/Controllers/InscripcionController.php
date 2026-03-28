<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscripcion;
use App\Models\Grupo;
use App\Models\User;

class InscripcionController extends Controller
{
    public function index()
    {
        $inscripciones = Inscripcion::with(['alumno', 'grupo'])->get();
        $alumnos = User::where('rol', 'alumno')->get();
        $grupos = Grupo::all();

        return view('inscripciones', compact('inscripciones', 'alumnos', 'grupos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alumno_id' => 'required',
            'grupo_id' => 'required'
        ]);

        Inscripcion::create([
            'alumno_id' => $request->alumno_id,
            'grupo_id' => $request->grupo_id
        ]);

        return redirect('/inscripciones')->with('success', 'Inscripción guardada correctamente');
    }
}