@extends('layouts.app')

@section('content')

<h2>Medicamentos</h2>

<a href="{{ route('medicamentos.create') }}" class="btn btn-success mb-3">Nuevo</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($medicamentos as $p)
        <tr>
            <td>{{ $p->nombre }}</td>
            <td>
                <a href="{{ route('medicamentos.edit', $p->id) }}" class="btn btn-warning">Editar</a>

                <form action="{{ route('medicamentos.destroy', $p->id) }}" method="POST" style="display:inline;">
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
