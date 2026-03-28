<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Horario;
use App\Models\Grupo;
use App\Models\Materia;
use App\Models\User;

class HorarioController extends Controller
{
    public function index()
    {
        $horarios = Horario::with(['grupo', 'materia', 'maestro'])->get();
        $grupos = Grupo::all();
        $materias = Materia::all();
        $maestros = User::where('rol', 'maestro')->get();

        return view('horarios', compact('horarios', 'grupos', 'materias', 'maestros'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'grupo_id' => 'required',
            'materia_id' => 'required',
            'maestro_id' => 'required',
            'dia' => 'required',
            'hora_inicio' => 'required',
            'hora_fin' => 'required'
        ]);

        Horario::create([
            'grupo_id' => $request->grupo_id,
            'materia_id' => $request->materia_id,
            'maestro_id' => $request->maestro_id,
            'dia' => $request->dia,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $request->hora_fin
        ]);

        return redirect('/horarios')->with('success', 'Horario guardado correctamente');
    }
}