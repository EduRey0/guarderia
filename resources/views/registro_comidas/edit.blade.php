<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1>Editar Registro de Comida</h1>

    <form action="{{ route('registro_comidas.update', $registro_comida->id_registrocomida) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>ID</label>
            <input type="text" class="form-control" value="{{ $registro_comida->id_registrocomida }}" disabled>
        </div>

        <div class="mb-3">
            <label>ID Niño</label>
            <input type="number" name="id_ninio" class="form-control" value="{{ $registro_comida->id_ninio }}">
        </div>

        <div class="mb-3">
            <label>ID Plato</label>
            <input type="number" name="id_plato" class="form-control" value="{{ $registro_comida->id_plato }}">
        </div>

        <div class="mb-3">
            <label>Fecha</label>
            <input type="date" name="fecha" class="form-control" value="{{ $registro_comida->fecha }}">
        </div>

        <div class="mb-3">
            <label>Cantidad</label>
            <input type="number" name="cantidad" class="form-control" value="{{ $registro_comida->cantidad }}">
        </div>

        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('registro_comidas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>

</div>

</body>
</html>