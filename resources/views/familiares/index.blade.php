@extends("layouts.template")

@section("content")

<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-success text-white text-center">
            <h3 class="mb-0">Lista de Familiares</h3>
        </div>

        <div class="card-body">
            <div class="mb-3 text-end">
                <a href="{{ route('familiares.create') }}" class="btn btn-success">Registrar</a>
            </div>

            <table class="table table-bordered table-striped text-center">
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
                    @foreach($familiares as $index => $familiar)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $familiar->id_fam }}</td>
                        <td>{{ $familiar->id_persona }}</td>
                        <td>{{ $familiar->DNI }}</td>
                        <td>{{ $familiar->dir }}</td>
                        <td>{{ $familiar->id_parentezco }}</td>
                        <td>{{ $familiar->id_ninio }}</td>
                        <td>
                            <a href="{{ route('familiares.edit', $familiar->id_fam) }}" class="btn btn-warning btn-sm">Editar</a>

                            <form action="{{ route('familiares.destroy', $familiar->id_fam) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection