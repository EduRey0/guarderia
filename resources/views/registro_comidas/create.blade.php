@extends('layouts.template')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Registro de Comida</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('registro_comidas.store') }}" method="post">
                        @csrf

                        <div class="mb-3">
                            <label>ID Niño</label>
                            <input type="number" name="id_ninio" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>ID Plato</label>
                            <input type="number" name="id_plato" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Fecha</label>
                            <input type="date" name="fecha" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Cantidad</label>
                            <input type="number" name="cantidad" class="form-control">
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-success">Guardar</button>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection