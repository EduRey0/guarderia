@extends('layouts.template')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Registro de Menú</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('menus.store') }}" method="post">
                        @csrf

                        <div class="mb-3">
                            <label for="id_plato" class="form-label">ID Plato</label>
                            <input type="text" class="form-control" id="id_plato" name="id_plato" placeholder="Ej. 1">
                        </div>

                        <div class="mb-3">
                            <label for="id_ingrediente" class="form-label">ID Ingrediente</label>
                            <input type="text" class="form-control" id="id_ingrediente" name="id_ingrediente" placeholder="Ej. 1">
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