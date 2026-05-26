@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-lg border-0">

            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Centros Educativos</h4>
            </div>

            <div class="card-body p-4">

                @if(session('success'))
                    <div class="alert alert-success text-center">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger text-center">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="d-flex justify-content-end mb-3">
                    <a class="btn btn-success" href="{{ route('centro_educativo.create') }}">
                        Registrar
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle text-center">

                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Centro Educativo</th>
                                <th>Costo</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($centros as $centro)
                                <tr>
                                    <td class="fw-bold">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ $centro->nom }}
                                    </td>

                                    <td>
                                        <span class="badge bg-info text-dark">
                                            ${{ number_format($centro->costo, 2) }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-2">

                                            <a class="btn btn-warning btn-sm"
                                               href="{{ route('centro_educativo.edit', $centro) }}">
                                                Editar
                                            </a>

                                            <form action="{{ route('centro_educativo.destroy', $centro) }}"
                                                  method="POST">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('¿Seguro que deseas eliminar este centro educativo?')">
                                                    Eliminar
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        No hay centros registrados.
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