@extends('layouts.app')

@section('content')

<h2>Editar Médico</h2>

<form action="{{ route('medicos.update', $medico->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nombre" value="{{ $medico->nombre }}" class="form-control mb-2" placeholder="Nombre" required>

    <select name="establecimiento_id" class="form-select mb-2" required>
        <option value="">-- Seleccione un establecimiento --</option>
        @foreach($establecimientos as $e)
            <option value="{{ $e->id }}" {{ $medico->establecimiento_id == $e->id ? 'selected' : '' }}>
                {{ $e->nombre }}
            </option>
        @endforeach
    </select>

    <button class="btn btn-warning">Actualizar</button>
    <a href="{{ route('medicos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

@endsection
