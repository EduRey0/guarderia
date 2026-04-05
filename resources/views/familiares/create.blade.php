@extends('layouts.template')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Registro de Familiar</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('familiares.store') }}" method="post">
                        @csrf

                        <div class="mb-3">
                            <label for="id_persona" class="form-label">ID Persona</label>
                            <input type="text" class="form-control" id="id_persona" name="id_persona" placeholder="Ej. 1">
                        </div>

                        <div class="mb-3">
                            <label for="DNI" class="form-label">DNI</label>
                            <input type="text" class="form-control" id="DNI" name="DNI" placeholder="Ej. 12345678">
                        </div>

                        <div class="mb-3">
                            <label for="dir" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="dir" name="dir" placeholder="Ej. Calle 123">
                        </div>

                        <div class="mb-3">
                            <label for="id_parentezco" class="form-label">ID Parentezco</label>
                            <input type="text" class="form-control" id="id_parentezco" name="id_parentezco" placeholder="Ej. 1">
                        </div>

                        <div class="mb-3">
                            <label for="id_ninio" class="form-label">ID Niño</label>
                            <input type="text" class="form-control" id="id_ninio" name="id_ninio" placeholder="Ej. 1">
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-success">
                                Guardar
                            </button>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection