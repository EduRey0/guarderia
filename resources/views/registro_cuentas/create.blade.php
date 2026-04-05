@extends('layouts.template')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Registro de Cuenta</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('registro_cuentas.store') }}" method="post">
                        @csrf

                        <div class="mb-3">
                            <label>ID Familiar</label>
                            <input type="number" name="id_fam" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Cuenta</label>
                            <input type="number" step="0.01" name="cuenta" class="form-control">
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