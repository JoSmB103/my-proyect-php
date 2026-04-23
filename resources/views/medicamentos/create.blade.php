@extends('layouts.app')

@section('content')

<h2>Nuevo Medicamento</h2>

<form action="{{ route('medicamentos.store') }}" method="POST">
    @csrf

    <input type="text" name="nombre" placeholder="Nombre" class="form-control mb-2">

    <button class="btn btn-primary">Guardar</button>
</form>

@endsection
