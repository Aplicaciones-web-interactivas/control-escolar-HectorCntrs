@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
    <h1>Usuarios</h1>

    <button type="button" onclick="toggleForm('form-usuarios')">Nuevo usuario</button>

    <div id="form-usuarios" class="form-box">
        <form action="/usuarios" method="POST">
            @csrf

            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="clave" placeholder="Clave" required>
            <input type="password" name="password" placeholder="Password" required>

            <select name="rol" required>
                <option value="">Selecciona rol</option>
                <option value="maestro">Maestro</option>
                <option value="alumno">Alumno</option>
            </select>

            <select name="is_activo" required>
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
            </select>

            <button type="submit">Guardar</button>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Clave</th>
            <th>Rol</th>
            <th>Activo</th>
        </tr>
        @foreach($usuarios as $usuario)
            <tr>
                <td>{{ $usuario->id }}</td>
                <td>{{ $usuario->nombre }}</td>
                <td>{{ $usuario->clave }}</td>
                <td>{{ $usuario->rol }}</td>
                <td>{{ $usuario->is_activo }}</td>
            </tr>
        @endforeach
    </table>
@endsection