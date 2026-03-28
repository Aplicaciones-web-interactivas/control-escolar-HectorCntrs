@extends('layouts.app')

@section('title', 'Tareas del Alumno')

@section('content')
    <h1>Tareas del Alumno</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Descripción</th>
            <th>Fecha entrega</th>
        </tr>
        @foreach($tareas as $tarea)
            <tr>
                <td>{{ $tarea->id }}</td>
                <td>{{ $tarea->titulo }}</td>
                <td>{{ $tarea->descripcion }}</td>
                <td>{{ $tarea->fecha_entrega }}</td>
            </tr>
        @endforeach
    </table>
@endsection