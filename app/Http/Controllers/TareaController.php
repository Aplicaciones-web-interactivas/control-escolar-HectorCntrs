<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarea;
use App\Models\Grupo;
use App\Models\User;
use App\Models\Inscripcion;

class TareaController extends Controller
{
    public function index()
    {
        $tareas = Tarea::with(['maestro', 'grupo'])->get();
        $maestros = User::where('rol', 'maestro')->get();
        $grupos = Grupo::all();

        return view('tareas', compact('tareas', 'maestros', 'grupos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'maestro_id' => 'required',
            'grupo_id' => 'required',
            'titulo' => 'required',
            'descripcion' => 'nullable',
            'fecha_entrega' => 'nullable|date'
        ]);

        Tarea::create([
            'maestro_id' => $request->maestro_id,
            'grupo_id' => $request->grupo_id,
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'fecha_entrega' => $request->fecha_entrega
        ]);

        return redirect('/tareas')->with('success', 'Tarea guardada correctamente');
    }

    public function tareasAlumno($alumnoId)
    {
        $inscripcion = Inscripcion::where('alumno_id', $alumnoId)->first();

        if (!$inscripcion) {
            $tareas = collect();
        } else {
            $tareas = Tarea::where('grupo_id', $inscripcion->grupo_id)->get();
        }

        return view('tareas_alumno', compact('tareas', 'alumnoId'));
    }
}