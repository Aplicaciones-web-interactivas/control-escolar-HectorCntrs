@extends('layouts.app')

@section('title', 'Calificaciones')

@section('content')
    <h1>Calificaciones</h1>

    <button type="button" onclick="toggleForm('form-calificaciones')">Nueva calificación</button>

    <div id="form-calificaciones" class="form-box">
        <form method="POST" action="/calificaciones">
            @csrf

            <select name="alumno_id" required>
                <option value="">Selecciona alumno</option>
                @foreach($alumnos as $alumno)
                    <option value="{{ $alumno->id }}">{{ $alumno->nombre }}</option>
                @endforeach
            </select>

            <select name="materia_id" required>
                <option value="">Selecciona materia</option>
                @foreach($materias as $materia)
                    <option value="{{ $materia->id }}">{{ $materia->nombre }}</option>
                @endforeach
            </select>

            <input type="number" step="0.1" name="calificacion" placeholder="Calificación" required>

            <button type="submit">Guardar</button>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Alumno ID</th>
            <th>Materia ID</th>
            <th>Calificación</th>
        </tr>
        @foreach($calificaciones as $calificacion)
            <tr>
                <td>{{ $calificacion->id }}</td>
                <td>{{ $calificacion->alumno_id }}</td>
                <td>{{ $calificacion->materia_id }}</td>
                <td>{{ $calificacion->calificacion }}</td>
            </tr>
        @endforeach
    </table>
@endsection