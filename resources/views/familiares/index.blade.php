@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-11">
        <div class="card shadow-lg border-0">

            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Familiares</h4>
            </div>

            <div class="card-body p-4">

                <div class="d-flex justify-content-end mb-3">
                    <a class="btn btn-success" href="{{ route('familiares.create') }}">
                        Registrar
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>ID Familiar</th>
                                <th>ID Persona</th>
                                <th>DNI</th>
                                <th>Dirección</th>
                                <th>ID Parentezco</th>
                                <th>ID Niño</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($familiares as $familiar)
                                <tr>
                                    <td class="fw-bold">{{ $loop->iteration }}</td>
                                    <td>{{ $familiar->id_fam }}</td>
                                    <td>{{ $familiar->id_persona }}</td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $familiar->DNI }}
                                        </span>
                                    </td>
                                    <td>{{ $familiar->dir }}</td>
                                    <td>{{ $familiar->id_parentezco }}</td>
                                    <td>{{ $familiar->id_ninio }}</td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a class="btn btn-warning btn-sm"
                                               href="{{ route('familiares.edit', $familiar) }}">
                                                Editar
                                            </a>

                                            <form action="{{ route('familiares.destroy', $familiar) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('¿Seguro que deseas eliminar este familiar?')">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">No hay familiares registrados.</td>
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