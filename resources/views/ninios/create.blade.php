@extends('layouts.template')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Registro de Niño</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('ninios.store') }}" method="post">
                        @csrf

                        <div class="mb-3">
                            <label for="matricula" class="form-label">Matrícula</label>
                            <input type="text" class="form-control" id="matricula" name="matricula" placeholder="Ej. 12345">
                        </div>

                        <div class="mb-3">
                            <label for="fecha" class="form-label">Fecha</label>
                            <input type="date" class="form-control" id="fecha" name="fecha">
                        </div>

                        <div class="mb-3">
                            <label for="id_persona" class="form-label">ID Persona</label>
                            <input type="text" class="form-control" id="id_persona" name="id_persona" placeholder="Ej. 1">
                        </div>

                        <div class="mb-3">
                            <label for="id_centro" class="form-label">ID Centro</label>
                            <input type="text" class="form-control" id="id_centro" name="id_centro" placeholder="Ej. 1">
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