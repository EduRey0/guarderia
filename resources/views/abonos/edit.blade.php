<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Abono</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Editar Abono</h1>

        <form action="{{ route('abonos.update', $abono->id_abono) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">ID Abono</label>
                <input type="number" class="form-control" value="{{ $abono->id_abono }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Cantidad</label>
                <input type="number" name="cantidad" class="form-control" value="{{ $abono->cantidad }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha</label>
                <input type="date" name="fecha" class="form-control" value="{{ $abono->fecha }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">ID RegCuenta</label>
                <input type="number" name="id_regcuenta" class="form-control" value="{{ $abono->id_regcuenta }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('abonos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>