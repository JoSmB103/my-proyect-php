@extends('layouts.app')

@section('content')

<h2>Nuevo Paciente</h2>

<form action="{{ route('pacientes.store') }}" method="POST">
    @csrf

    <input type="text" name="nombre" placeholder="Nombre" class="form-control mb-2">
    <input type="number" name="edad" placeholder="Edad" class="form-control mb-2">

    <button class="btn btn-primary">Guardar</button>
</form>

@endsection
