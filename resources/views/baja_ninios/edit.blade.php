<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Baja Niño</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Editar Baja Niño</h1>

        <form action="{{ route('baja_ninios.update', $baja_ninio->id_baja) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">ID Baja</label>
                <input type="number" class="form-control" value="{{ $baja_ninio->id_baja }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">ID Niño</label>
                <input type="number" name="id_ninio" class="form-control" value="{{ $baja_ninio->id_ninio }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Motivo</label>
                <input type="text" name="motivo" class="form-control" value="{{ $baja_ninio->motivo }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha" class="form-control" value="{{ $baja_ninio->fecha }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('baja_ninios.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>