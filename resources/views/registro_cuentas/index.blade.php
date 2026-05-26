@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-lg border-0">

            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Registro de Cuentas</h4>
            </div>

            <div class="card-body p-4">

                <div class="d-flex justify-content-end mb-3">
                    <a class="btn btn-success" href="{{ route('registro_cuentas.create') }}">
                        Registrar
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle text-center">

                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Familiar</th>
                                <th>Cuenta</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($registros as $r)
                                <tr>
                                    <td class="fw-bold">{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $r->familiar_nom }}
                                        {{ $r->familiar_ap }}
                                        {{ $r->familiar_am }}
                                    </td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $r->cuenta }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('registro_cuentas.edit', $r->id_regcuenta) }}"
                                               class="btn btn-warning btn-sm">
                                                Editar
                                            </a>

                                            <form action="{{ route('registro_cuentas.destroy', $r->id_regcuenta) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('¿Seguro que deseas eliminar este registro de cuenta?')">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">No hay registros.</td>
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