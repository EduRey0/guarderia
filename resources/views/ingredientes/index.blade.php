@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0">

            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Ingredientes</h4>
            </div>

            <div class="card-body p-4">

                <div class="d-flex justify-content-end mb-3">
                    <a class="btn btn-success" href="{{ route('ingredientes.create') }}">
                        Registrar
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>ID Ingrediente</th>
                                <th>Nombre</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($ingredientes as $ingrediente)
                                <tr>
                                    <td class="fw-bold">{{ $loop->iteration }}</td>
                                    <td>{{ $ingrediente->id_ingrediente }}</td>
                                    <td>{{ $ingrediente->nombre }}</td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a class="btn btn-warning btn-sm"
                                               href="{{ route('ingredientes.edit', $ingrediente) }}">
                                                Editar
                                            </a>

                                            <form action="{{ route('ingredientes.destroy', $ingrediente) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('¿Seguro que deseas eliminar este ingrediente?')">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">No hay ingredientes registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection