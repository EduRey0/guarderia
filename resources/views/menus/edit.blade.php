<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Menú</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Editar Menú</h1>

        <form action="{{ route('menus.update', $menu->id_menu) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">ID Menú</label>
                <input type="number" class="form-control" value="{{ $menu->id_menu }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">ID Plato</label>
                <input type="text" name="id_plato" class="form-control" value="{{ $menu->id_plato }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">ID Ingrediente</label>
                <input type="text" name="id_ingrediente" class="form-control" value="{{ $menu->id_ingrediente }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="{{ route('menus.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</body>
</html>