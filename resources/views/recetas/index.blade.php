@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Recetas</h2>
    <a href="{{ route('recetas.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Nueva Receta
    </a>
</div>

<div class="card shadow">
    <div class="card-body">

        <table class="table table-hover table-bordered align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>Fecha</th>
                    <th>N° Receta</th>
                    <th>Médico</th>
                    <th>Paciente</th>
                    <th>Establecimiento</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recetas as $r)
                <tr>
                    <td>{{ $r->fecha }}</td>
                    <td>{{ $r->numero_receta }}</td>

                    <td>{{ $r->medico->nombre ?? 'N/A' }}</td>
                    <td>{{ $r->paciente->nombre ?? 'N/A' }}</td>

                    <td>
                        {{ $r->medico->establecimiento->nombre ?? 'N/A' }}
                    </td>

                    <td>
                        <a href="{{ route('recetas.show', $r->id) }}" class="btn btn-info btn-sm">
                            Ver
                        </a>

                        <a href="{{ route('recetas.edit', $r->id) }}" class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <form action="{{ route('recetas.destroy', $r->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Eliminar esta receta?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">No hay recetas registradas</td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>
</div>

@endsection
