@extends('layouts.app')

@section('content')

<h2>Editar Paciente</h2>

<form action="{{ route('pacientes.update', $paciente->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nombre" value="{{ $paciente->nombre }}" class="form-control mb-2">
    <input type="number" name="edad" value="{{ $paciente->edad }}" class="form-control mb-2">

    <button class="btn btn-warning">Actualizar</button>
</form>

@endsection
