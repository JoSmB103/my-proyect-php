@extends('layouts.app')

@section('content')

<h2>Editar Establecimiento</h2>

<form action="{{ route('establecimientos.update', $establecimiento->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nombre" value="{{ $establecimiento->nombre }}" class="form-control mb-2">
    <input type="text" name="direccion" value="{{ $establecimiento->direccion }}" class="form-control mb-2">

    <button class="btn btn-warning">Actualizar</button>
</form>

@endsection
