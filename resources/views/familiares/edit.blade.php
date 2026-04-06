<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Familiar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Editar Familiar</h1>

            <form action="{{ route('familiares.update', $familiar->id_fam) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">ID Familiar</label>
                <input type="number" class="form-control" value="{{ $familiar->id_fam }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">ID Persona</label>
                <input type="text" name="id_persona" class="form-control" value="{{ $familiar->id_persona }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">DNI</label>
                <input type="text" name="DNI" class="form-control" value="{{ $familiar->DNI }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Dirección</label>
                <input type="text" name="dir" class="form-control" value="{{ $familiar->dir }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">ID Parentezco</label>
                <input type="text" name="id_parentezco" class="form-control" value="{{ $familiar->id_parentezco }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">ID Niño</label>
                <input type="text" name="id_ninio" class="form-control" value="{{ $familiar->id_ninio }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('familiares.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>