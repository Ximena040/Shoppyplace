<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - citas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container py-5">

    <h1>Dashboard - agenda</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('citas.create') }}" class="btn btn-primary mb-3">+ Nueva cita para agendar</a>
    <a href="{{ route('home') }}" class="btn btn-primary mb-3"><- de nuevo al Inicio</a>


    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>fecha</th>
                <th>motivo</th>
                <th>agente</th>
                <th>Acciones</th>
            </tr>
        </thead>
<tbody>
    @foreach($citas as $cita)  
    <tr>
        <td>{{ $cita->id }}</td>
        <td>{{ $cita->fecha }}</td>
        <td>{{ $cita->motivo }}</td>
        <td>{{ $cita->agente }}</td>
        <td>
            <a href="{{ route('citas.edit', $cita->id) }}" class="btn btn-warning btn-sm">Editar</a>
            <form action="{{ route('citas.destroy', $cita->id) }}" method="POST" style="display:inline-block">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que quieres eliminar esta cita agendada?')">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</tbody>
</html>
