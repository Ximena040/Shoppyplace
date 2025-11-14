<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Viviendas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container py-5">

    <h1>Dashboard - Viviendas</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('viviendas.create') }}" class="btn btn-primary mb-3">+ Nueva Vivienda</a>
    <a href="{{ route('dashboard') }}" class="btn btn-primary mb-3"><- de nuevo al dashboard</a>


    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Precio</th>
                <th>Descripción</th>
                <th>Propietario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($viviendas as $vivienda)
            <tr>
                <td>{{ $vivienda->id }}</td>
                <td>{{ $vivienda->precio }}</td>
                <td>{{ $vivienda->descripcion }}</td>
                <td>{{ $vivienda->propietario }}</td>
                <td>
                    <a href="{{ route('viviendas.edit', $vivienda->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('viviendas.destroy', $vivienda->id) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que quieres eliminar esta vivienda?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
