@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-11">
        <div class="card shadow-lg border-0">

            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Registro de Comidas</h4>
            </div>

            <div class="card-body p-4">

                <div class="d-flex justify-content-end mb-3">
                    <a class="btn btn-success" href="{{ route('registro_comidas.create') }}">
                        Registrar
                    </a>
                </div>

                <div class="table-responsive">

                    <table class="table table-hover table-striped align-middle text-center">

                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Niño</th>
                                <th>Plato</th>
                                <th>Fecha</th>
                                <th>Cantidad</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($registros as $r)

                                <tr>

                                    <td class="fw-bold">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ $r->ninio_nom }}
                                        {{ $r->ninio_ap }}
                                        {{ $r->ninio_am }}
                                    </td>

                                    <td>
                                        {{ $r->plato }}
                                    </td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $r->fecha }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $r->cantidad }}
                                        </span>
                                    </td>

                                    <td>

                                        <div class="d-flex justify-content-center gap-2">

                                            <a href="{{ route('registro_comidas.edit', $r->id_registrocomida) }}"
                                               class="btn btn-warning btn-sm">
                                                Editar
                                            </a>

                                            <form action="{{ route('registro_comidas.destroy', $r->id_registrocomida) }}"
                                                  method="POST">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('¿Seguro que deseas eliminar este registro?')">

                                                    Eliminar

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6">
                                        No hay registros.
                                    </td>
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