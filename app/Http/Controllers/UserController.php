<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $usuarios = User::all();
        return view('usuarios', compact('usuarios'));
    }

    public function store(Request $request)
    {
        User::create([
            'nombre' => $request->nombre,
            'clave' => $request->clave,
            'password' => bcrypt($request->password),
            'rol' => $request->rol,
            'is_activo' => $request->is_activo
        ]);

        return redirect('/usuarios');
    }
}