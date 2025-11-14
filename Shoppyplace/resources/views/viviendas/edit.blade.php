<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Vivienda</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container py-5">

    <h1>Editar Vivienda</h1>

    <form action="{{ route('viviendas.update', $vivienda->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" id="precio" class="form-control" value="{{ $vivienda->precio }}" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="form-control" required>{{ $vivienda->descripcion }}</textarea>
        </div>

        <div class="mb-3">
            <label for="propietario" class="form-label">Propietario</label>
            <input type="text" name="propietario" id="propietario" class="form-control" value="{{ $vivienda->propietario }}" required>
        </div>

        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="{{ route('viviendas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>

</body>
</html>
