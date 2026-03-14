<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grupo;

class GrupoController extends Controller
{
    public function index()
    {
        $grupos = Grupo::all();
        return view('grupos.index', compact('grupos'));
    }

    public function create()
    {
        return view('grupos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_grupo' => 'required',
            'grado' => 'required'
        ]);

        Grupo::create([
            'nombre_grupo' => $request->nombre_grupo,
            'grado' => $request->grado
        ]);

        return redirect('/grupos')->with('success');
    }
}