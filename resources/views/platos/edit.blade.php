<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Plato</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1>Editar Plato</h1>

    <form action="{{ route('platos.update', $plato->id_plato) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>ID Plato</label>
            <input type="text" class="form-control" value="{{ $plato->id_plato }}" disabled>
        </div>

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ $plato->nombre }}">
        </div>

        <div class="mb-3">
            <label>Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control" value="{{ $plato->precio }}">
        </div>

        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('platos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>

</div>

</body>
</html>