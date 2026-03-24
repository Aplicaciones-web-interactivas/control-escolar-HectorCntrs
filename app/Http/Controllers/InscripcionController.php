<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscripcion;

class InscripcionController extends Controller
{
    public function index()
    {
        $inscripciones = Inscripcion::with(['alumno', 'grupo'])->get();
        return response()->json($inscripciones);
    }

    public function store(Request $request)
    {
        $request->validate([
            'alumno_id' => 'required',
            'grupo_id' => 'required'
        ]);

        $inscripcion = Inscripcion::create([
            'alumno_id' => $request->alumno_id,
            'grupo_id' => $request->grupo_id
        ]);

        return response()->json([
            'message' => 'Inscripción guardada correctamente',
            'data' => $inscripcion
        ]);
    }
}