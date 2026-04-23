@extends('layouts.app')

@section('content')

<h2>Nuevo Establecimiento</h2>

<form action="{{ route('establecimientos.store') }}" method="POST">
    @csrf

    <input type="text" name="nombre" placeholder="Nombre" class="form-control mb-2">
    <input type="text" name="direccion" placeholder="Dirección" class="form-control mb-2">

    <button class="btn btn-primary">Guardar</button>
</form>

@endsection
