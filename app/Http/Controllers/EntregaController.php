<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entrega;
use App\Models\Tarea;
use App\Models\User;

class EntregaController extends Controller
{
    public function index()
    {
        $entregas = Entrega::with(['tarea', 'alumno'])->get();
        $tareas = Tarea::all();
        $alumnos = User::where('rol', 'alumno')->get();

        return view('entregas', compact('entregas', 'tareas', 'alumnos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tarea_id' => 'required',
            'alumno_id' => 'required',
            'archivo' => 'required|mimes:pdf|max:2048'
        ]);

        $rutaArchivo = $request->file('archivo')->store('entregas', 'public');

        Entrega::create([
            'tarea_id' => $request->tarea_id,
            'alumno_id' => $request->alumno_id,
            'archivo' => $rutaArchivo,
            'fecha_subida' => now()
        ]);

        return redirect('/entregas')->with('success', 'Entrega guardada correctamente');
    }
}