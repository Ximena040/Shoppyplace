<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Vivienda</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container py-5">

    <h1>Editar Vivienda</h1>

    <form action="{{ route('citas.update', $citas->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="fecha" class="form-label">fecha</label>
            <input type="datatime" step="0.01" name="fecha" id="fecha" class="form-control" value="{{ $citas->fecha }}" required>
        </div>

        <div class="mb-3">
            <label for="motivo" class="form-label">motivo</label>
            <textarea name="motivo" id="motivo" class="form-control" required>{{ $citas->motivo }}</textarea>
        </div>

        <div class="mb-3">
            <label for="agente" class="form-label">agente</label>
            <input type="text" name="agente" id="agente" class="form-control" value="{{ $citas->agente }}" required>
        </div>

        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="{{ route('citas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>

</body>
</html>