@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-lg border-0">

            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Abonos</h4>
            </div>

            <div class="card-body p-4">

                <div class="d-flex justify-content-end mb-3">
                    <a class="btn btn-success" href="{{ route('abonos.create') }}">
                        Registrar
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Cantidad</th>
                                <th>Fecha</th>
                                <th>Nombre Niño</th>
                                <th>Nombre Familiar</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($abonos as $abono)
                                <tr>
                                    <td class="fw-bold">{{ $loop->iteration }}</td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            ${{ $abono->cantidad }}
                                        </span>
                                    </td>

                                    <td>{{ $abono->fecha }}</td>

                                    <td>{{ $abono->nombre_ninio }}</td>

                                    <td>{{ $abono->nombre_familiar }}</td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a class="btn btn-warning btn-sm"
                                               href="{{ route('abonos.edit', $abono->id_abono) }}">
                                                Editar
                                            </a>

                                            <form action="{{ route('abonos.destroy', $abono->id_abono) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('¿Seguro que deseas eliminar este abono?')">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">No hay abonos registrados.</td>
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