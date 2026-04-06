@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-warning text-dark text-center">
                <h4 class="mb-0">Editar Familiar</h4>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('familiares.update', ['familiar' => $familiar->getKey()]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">ID Familiar</label>
                        <input type="text" name="id_fam" class="form-control" value="{{ $familiar->id_fam }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ID Persona</label>
                        <input type="text" name="id_persona" class="form-control" value="{{ $familiar->id_persona }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">DNI</label>
                        <input type="text" name="DNI" class="form-control" value="{{ $familiar->DNI }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Dirección</label>
                        <input type="text" name="dir" class="form-control" value="{{ $familiar->dir }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ID Parentezco</label>
                        <input type="text" name="id_parentezco" class="form-control" value="{{ $familiar->id_parentezco }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ID Niño</label>
                        <input type="text" name="id_ninio" class="form-control" value="{{ $familiar->id_ninio }}">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('familiares.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-warning">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection