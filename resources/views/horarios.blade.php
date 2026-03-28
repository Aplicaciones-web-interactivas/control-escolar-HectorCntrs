@extends('layouts.app')

@section('title', 'Horarios')

@section('content')
    <h1>Horarios</h1>

    <button type="button" onclick="toggleForm('form-horarios')">Nuevo horario</button>

    <div id="form-horarios" class="form-box">
        <form method="POST" action="/horarios">
            @csrf

            <select name="grupo_id" required>
                <option value="">Selecciona grupo</option>
                @foreach($grupos as $grupo)
                    <option value="{{ $grupo->id }}">{{ $grupo->nombre_grupo }}</option>
                @endforeach
            </select>

            <select name="materia_id" required>
                <option value="">Selecciona materia</option>
                @foreach($materias as $materia)
                    <option value="{{ $materia->id }}">{{ $materia->nombre }}</option>
                @endforeach
            </select>

            <select name="maestro_id" required>
                <option value="">Selecciona maestro</option>
                @foreach($maestros as $maestro)
                    <option value="{{ $maestro->id }}">{{ $maestro->nombre }}</option>
                @endforeach
            </select>

            <input type="text" name="dia" placeholder="Día" required>
            <input type="time" name="hora_inicio" required>
            <input type="time" name="hora_fin" required>

            <button type="submit">Guardar</button>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Grupo ID</th>
            <th>Materia ID</th>
            <th>Maestro ID</th>
            <th>Día</th>
            <th>Hora inicio</th>
            <th>Hora fin</th>
        </tr>
        @foreach($horarios as $horario)
            <tr>
                <td>{{ $horario->id }}</td>
                <td>{{ $horario->grupo_id }}</td>
                <td>{{ $horario->materia_id }}</td>
                <td>{{ $horario->maestro_id }}</td>
                <td>{{ $horario->dia }}</td>
                <td>{{ $horario->hora_inicio }}</td>
                <td>{{ $horario->hora_fin }}</td>
            </tr>
        @endforeach
    </table>
@endsection