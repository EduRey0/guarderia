@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-lg border-0">

            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Alergias</h4>
            </div>

            <div class="card-body p-4">

                <div class="d-flex justify-content-end mb-3">
                    <a class="btn btn-success" href="{{ route('alergias.create') }}">
                        Registrar
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>ID Alergia</th>
                                <th>Nombre Ingrediente</th>
                                <th>Nombre Niño</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($alergias as $alergia)
                                <tr>
                                    <td class="fw-bold">{{ $loop->iteration }}</td>
                                    <td>{{ $alergia->id_alergia }}</td>
                                    <td>{{ $alergia->nombre_ingrediente }}</td>
                                    <td>{{ $alergia->nombre_ninio }}</td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a class="btn btn-warning btn-sm"
                                               href="{{ route('alergias.edit', $alergia->id_alergia) }}">
                                                Editar
                                            </a>

                                            <form action="{{ route('alergias.destroy', $alergia->id_alergia) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('¿Seguro que deseas eliminar esta alergia?')">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">No hay alergias registradas.</td>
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