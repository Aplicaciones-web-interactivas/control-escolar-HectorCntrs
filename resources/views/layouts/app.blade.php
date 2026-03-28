<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Control Escolar')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        nav {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ccc;
        }

        nav a {
            margin-right: 12px;
            text-decoration: none;
            color: black;
        }

        h1 {
            margin-bottom: 15px;
        }

        button,
        input,
        select,
        textarea {
            padding: 8px;
            margin-bottom: 10px;
        }

        input,
        select,
        textarea {
            width: 300px;
            max-width: 100%;
            display: block;
        }

        textarea {
            height: 100px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #999;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        .form-box {
            margin-top: 15px;
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ccc;
            display: none;
        }

        .btn-link {
            display: inline-block;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

    <nav>
        <a href="/">Inicio</a>
        <a href="/grupos">Grupos</a>
        <a href="/materias">Materias</a>
        <a href="/horarios">Horarios</a>
        <a href="/calificaciones">Calificaciones</a>
        <a href="/tareas">Tareas</a>
        <a href="/entregas">Entregas</a>
        <a href="/usuarios">Usuarios</a>
    </nav>

    @yield('content')

    <script>
        function toggleForm(id) {
            const form = document.getElementById(id);

            if (form.style.display === 'none' || form.style.display === '') {
                form.style.display = 'block';
            } else {
                form.style.display = 'none';
            }
        }
    </script>
</body>

</html>