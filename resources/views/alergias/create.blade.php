@extends('layouts.template')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Registro de Alergia</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('alergias.store') }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label for="id_ingrediente" class="form-label">Id Ingrediente</label>
                            <input type="number" class="form-control" id="id_ingrediente" name="id_ingrediente" placeholder="Ej. 15">
                        </div>

                        <div class="mb-3">
                            <label for="id_ninio" class="form-label">Id Niño</label>
                            <input type="number" class="form-control" id="id_ninio" name="id_ninio" placeholder="Ej. 8">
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