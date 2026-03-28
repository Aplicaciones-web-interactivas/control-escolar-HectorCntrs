@extends('layouts.app')

@section('title', 'Grupos')

@section('content')
    <h1>Grupos</h1>

    <button type="button" onclick="toggleForm('form-grupos')">Nuevo grupo</button>

    <div id="form-grupos" class="form-box">
        <form method="POST" action="/grupos">
            @csrf
            <input type="text" name="nombre_grupo" placeholder="Nombre del grupo" required>
            <input type="text" name="grado" placeholder="Grado" required>
            <button type="submit">Guardar</button>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre del grupo</th>
            <th>Grado</th>
        </tr>
        @foreach($grupos as $grupo)
            <tr>
                <td>{{ $grupo->id }}</td>
                <td>{{ $grupo->nombre_grupo }}</td>
                <td>{{ $grupo->grado }}</td>
            </tr>
        @endforeach
    </table>
@endsection