@extends('layouts.app')

@section('title', 'Tareas')

@section('content')
    <h1>Tareas</h1>

    <button type="button" onclick="toggleForm('form-tareas')">Nueva tarea</button>

    <div id="form-tareas" class="form-box">
        <form method="POST" action="/tareas">
            @csrf

            <select name="maestro_id" required>
                <option value="">Selecciona maestro</option>
                @foreach($maestros as $maestro)
                    <option value="{{ $maestro->id }}">{{ $maestro->nombre }}</option>
                @endforeach
            </select>

            <select name="grupo_id" required>
                <option value="">Selecciona grupo</option>
                @foreach($grupos as $grupo)
                    <option value="{{ $grupo->id }}">{{ $grupo->nombre_grupo }}</option>
                @endforeach
            </select>

            <input type="text" name="titulo" placeholder="Título" required>
            <textarea name="descripcion" placeholder="Descripción" required></textarea>
            <input type="date" name="fecha_entrega" required>

            <button type="submit">Guardar</button>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Maestro ID</th>
            <th>Grupo ID</th>
            <th>Título</th>
            <th>Descripción</th>
            <th>Fecha entrega</th>
        </tr>
        @foreach($tareas as $tarea)
            <tr>
                <td>{{ $tarea->id }}</td>
                <td>{{ $tarea->maestro_id }}</td>
                <td>{{ $tarea->grupo_id }}</td>
                <td>{{ $tarea->titulo }}</td>
                <td>{{ $tarea->descripcion }}</td>
                <td>{{ $tarea->fecha_entrega }}</td>
            </tr>
        @endforeach
    </table>
@endsection