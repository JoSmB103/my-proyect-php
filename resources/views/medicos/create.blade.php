@extends('layouts.app')

@section('content')

<h2>Nuevo Médico</h2>

<form action="{{ route('medicos.store') }}" method="POST">
    @csrf

    <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre" required>

    <select name="establecimiento_id" class="form-select mb-2" required>
        <option value="">-- Seleccione un establecimiento --</option>
        @foreach($establecimientos as $e)
            <option value="{{ $e->id }}">
                {{ $e->nombre }}
            </option>
        @endforeach
    </select>

    <button class="btn btn-success">Guardar</button>
    <a href="{{ route('medicos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

@endsection
