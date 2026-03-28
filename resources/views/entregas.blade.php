@extends('layouts.app')

@section('title', 'Entregas')

@section('content')
    <h1>Entregas</h1>

    <button type="button" onclick="toggleForm('form-entregas')">Nueva entrega</button>

    <div id="form-entregas" class="form-box">
        <form method="POST" action="/entregas" enctype="multipart/form-data">
            @csrf

            <select name="tarea_id" required>
                <option value="">Selecciona tarea</option>
                @foreach($tareas as $tarea)
                    <option value="{{ $tarea->id }}">{{ $tarea->titulo }}</option>
                @endforeach
            </select>

            <select name="alumno_id" required>
                <option value="">Selecciona alumno</option>
                @foreach($alumnos as $alumno)
                    <option value="{{ $alumno->id }}">{{ $alumno->nombre }}</option>
                @endforeach
            </select>

            <input type="file" name="archivo" accept="application/pdf" required>
            <input type="date" name="fecha_subida" required>

            <button type="submit">Guardar</button>
        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Tarea ID</th>
            <th>Alumno ID</th>
            <th>Archivo</th>
            <th>Fecha subida</th>
        </tr>
        @foreach($entregas as $entrega)
            <tr>
                <td>{{ $entrega->id }}</td>
                <td>{{ $entrega->tarea_id }}</td>
                <td>{{ $entrega->alumno_id }}</td>
                <td><a href="{{ asset('storage/' . $entrega->archivo) }}" target="_blank">Ver PDF</a></td>
                <td>{{ $entrega->fecha_subida }}</td>
            </tr>
        @endforeach
    </table>
@endsection