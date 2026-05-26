@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card shadow-lg border-0">

            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Menús</h4>
            </div>

            <div class="card-body p-4">

                <div class="d-flex justify-content-end mb-3">
                    <a class="btn btn-success" href="{{ route('menus.create') }}">
                        Registrar
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle text-center">

                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Menú</th>
                                <th>Plato</th>
                                <th>Ingrediente</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($menus as $menu)
                                <tr>
                                    <td class="fw-bold">{{ $loop->iteration }}</td>

                                    <td>{{ $menu->id_menu }}</td>

                                    <td>{{ $menu->plato }}</td>

                                    <td>{{ $menu->ingrediente }}</td>

                                    <td>
                                        <div class="d-flex justify-content-center gap-2">

                                            <a class="btn btn-warning btn-sm"
                                               href="{{ route('menus.edit', $menu->id_menu) }}">
                                                Editar
                                            </a>

                                            <form action="{{ route('menus.destroy', $menu->id_menu) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('¿Seguro que deseas eliminar este menú?')">
                                                    Eliminar
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">No hay menús registrados.</td>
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