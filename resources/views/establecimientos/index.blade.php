@extends('layouts.app')

@section('content')

<h2>Establecimientos</h2>

<a href="{{ route('establecimientos.create') }}" class="btn btn-success mb-3">Nuevo</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($establecimientos as $p)
        <tr>
            <td>{{ $p->nombre }}</td>
            <td>{{ $p->direccion }}</td>
            <td>
                <a href="{{ route('establecimientos.edit', $p->id) }}" class="btn btn-warning">Editar</a>

                <form action="{{ route('establecimientos.destroy', $p->id) }}" method="POST" style="display:inline;">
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
