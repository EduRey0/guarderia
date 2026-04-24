@extends('layouts.template')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h1 class="alert alert-primary">Centros</h1>
            <div class="row">
            @foreach ($centros as $centro)
                <div class="col-4 pb-3">
                    <div class="card">
                        <div class="card-header">{{$centro->nom}}</div>
                        <div class="card-body">

                        </div>
                    </div>
                </div>
            @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
