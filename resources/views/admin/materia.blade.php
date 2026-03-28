@extends('layouts.app')

@section('title', 'Materias')

@section('content')
    <h1>Materias</h1>

    <button type="button" onclick="toggleForm('form-materias')">Nueva materia</button>

    <div id="form-materias" class="form-box">
        <form action="/materias" method="POST">
            @csrf

            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="clave" placeholder="Clave" required>

            <button type="submit">Guardar</button>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Clave</th>
        </tr>
        @foreach($materias as $materia)
            <tr>
                <td>{{ $materia->id }}</td>
                <td>{{ $materia->nombre }}</td>
                <td>{{ $materia->clave }}</td>
            </tr>
        @endforeach
    </table>
@endsection