@extends('layouts.app')

@section('content')

<h2>Editar Medicamento</h2>

<form action="{{ route('medicamentos.update', $medicamento->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nombre" value="{{ $medicamento->nombre }}" class="form-control mb-2">

    <button class="btn btn-warning">Actualizar</button>
</form>

@endsection
