@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <h1>Bienvenido al Sistema de Control Escolar</h1>

    <h2>Módulos del sistema</h2>

    <ul>
        <li><a href="/grupos">Ir a Grupos</a></li>
        <li><a href="/materias">Ir a Materias</a></li>
        <li><a href="/horarios">Ir a Horarios</a></li>
        <li><a href="/calificaciones">Ir a Calificaciones</a></li>
        <li><a href="/tareas">Ir a Tareas</a></li>
        <li><a href="/entregas">Ir a Entregas</a></li>
        <li><a href="/usuarios">Ir a Usuarios</a></li>
    </ul>

    <p>Proyecto de Control Escolar</p>
    <p>Héctor Salvador Contreras Álvarez</p>
@endsection