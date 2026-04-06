<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Parentezco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Editar Parentezco</h1>

        <form action="{{ route('parentescos.update', ['parentesco' => request()->route('parentesco')]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">ID Parentezco</label>
                <input type="number" class="form-control" value="{{ $parentezco->id_parentezco }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control" value="{{ $parentezco->nombre }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('parentescos.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>