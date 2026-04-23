@extends('layouts.app')

@section('content')

<h2>Pacientes</h2>

<a href="{{ route('pacientes.create') }}" class="btn btn-success mb-3">Nuevo</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Edad</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pacientes as $p)
        <tr>
            <td>{{ $p->nombre }}</td>
            <td>{{ $p->edad }}</td>
            <td>
                <a href="{{ route('pacientes.edit', $p->id) }}" class="btn btn-warning">Editar</a>

                <form action="{{ route('pacientes.destroy', $p->id) }}" method="POST" style="display:inline;">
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
