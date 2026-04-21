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
                            <select name="id_plato" id="id_plato" class="form-control">
                                    <option value="" disabled selected>Seleccionar Plato</option>
                                    @foreach($platos as $plato)
                                    <option value="{{ $plato->id_plato }}">{{ $plato->nombre }}</option>
                                    @endforeach
                                </select>
                        </div>

                        <div class="mb-3">
                            <label for="id_ingrediente" class="form-label">ID Ingrediente</label>
                            <select name="id_ingrediente" id="id_ingrediente" class="form-control">
                                    <option value="" disabled selected>Seleccionar Ingrediente</option>
                                    @foreach($ingrediente as $ing)
                                    <option value="{{ $ing->id_ingrediente }}">{{ $ing->nombre }}</option>
                                    @endforeach
                                </select>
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