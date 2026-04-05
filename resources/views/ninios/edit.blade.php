<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Niño</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Editar Niño</h1>

        <form action="{{ route('ninios.update', $ninio->id_ninio) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">ID Niño</label>
                <input type="number" class="form-control" value="{{ $ninio->id_ninio }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Matrícula</label>
                <input type="text" name="matricula" class="form-control" value="{{ $ninio->matricula }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha" class="form-control" value="{{ $ninio->fecha }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">ID Persona</label>
                <input type="text" name="id_persona" class="form-control" value="{{ $ninio->id_persona }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">ID Centro</label>
                <input type="text" name="id_centro" class="form-control" value="{{ $ninio->id_centro }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('ninios.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>