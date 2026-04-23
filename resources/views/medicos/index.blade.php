@extends('layouts.app')

@section('content')

<h2>Medicos</h2>

<a href="{{ route('medicos.create') }}" class="btn btn-success mb-3">Nuevo</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Establecimiento</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($medicos as $p)
        <tr>
            <td>{{ $p->nombre }}</td>
            <td>{{ $p->establecimiento->nombre ?? 'Sin asignar' }}</td>
            <td>
                <a href="{{ route('medicos.edit', $p->id) }}" class="btn btn-warning">Editar</a>

                <form action="{{ route('medicos.destroy', $p->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
