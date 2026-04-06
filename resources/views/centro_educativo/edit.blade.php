<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Centro Educativo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Editar Centro Educativo</h1>

        <form action="{{ route('centro_educativo.update', $centro_educativo->id_centro) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">ID Centro</label>
                <input type="number" class="form-control" value="{{ $centro_educativo->id_centro }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nom" class="form-control" value="{{ $centro_educativo->nom }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Costo</label>
                <input type="number" step="0.01" name="costo" class="form-control" value="{{ $centro_educativo->costo }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('centro_educativo.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>