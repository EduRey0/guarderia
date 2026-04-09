<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Registro Cuenta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h1>Editar Registro de Cuenta</h1>

    <form action="{{ route('registro_cuentas.update', $registro_cuenta->id_regcuenta) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>ID</label>
            <input type="text" class="form-control" value="{{ $registro_cuenta->id_regcuenta }}" disabled>
        </div>

        <div class="mb-3">
            <label>ID Familiar</label>
            <input type="number" name="id_fam" class="form-control" value="{{ $registro_cuenta->id_fam }}">
        </div>

        <div class="mb-3">
            <label>Cuenta</label>
            <input type="number" step="0.01" name="cuenta" class="form-control" value="{{ $registro_cuenta->cuenta }}">
        </div>

        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('registro_cuentas.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>

</div>

</body>
</html>