@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-11">
        <div class="card shadow-lg border-0">

            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Niños</h4>
            </div>

            <div class="card-body p-4">

                <div class="d-flex justify-content-end mb-3">
                    <a class="btn btn-success" href="{{ route('ninios.create') }}">
                        Registrar
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle text-center">

                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Niño</th>
                                <th>Matrícula</th>
                                <th>Fecha</th>
                                <th>Centro Educativo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($ninios as $ninio)
                                <tr>
                                    <td class="fw-bold">{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $ninio->persona_nom }}
                                        {{ $ninio->persona_ap }}
                                        {{ $ninio->persona_am }}
                                    </td>

                                    <td>{{ $ninio->matricula }}</td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $ninio->fecha }}
                                        </span>
                                    </td>

                                    <td>{{ $ninio->centro }}</td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a class="btn btn-warning btn-sm"
                                               href="{{ route('ninios.edit', $ninio->id_ninio) }}">
                                                Editar
                                            </a>

                                            <form action="{{ route('ninios.destroy', $ninio->id_ninio) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('¿Seguro que deseas eliminar este niño?')">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">No hay niños registrados.</td>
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