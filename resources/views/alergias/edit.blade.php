<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Alergia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Editar Alergia</h1>

        <form action="{{ route('alergias.update', $alergia->id_alergia) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">ID Alergia</label>
                <input type="number" class="form-control" value="{{ $alergia->id_alergia }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">ID Ingrediente</label>
                <input type="number" name="id_ingrediente" class="form-control" value="{{ $alergia->id_ingrediente }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">ID Niño</label>
                <input type="number" name="id_ninio" class="form-control" value="{{ $alergia->id_ninio }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('alergias.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>