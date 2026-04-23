@extends('layouts.report')

@section('content')

<div class="container">

    <h2 class="mb-4">Reporte de Recetas por Médico</h2>

    <!-- FILTRO -->
    <form method="GET" action="{{ route('reportes.recetas') }}" class="mb-4">
        <div class="row">
            <div class="col-md-6">
                <select name="medico_id" class="form-control" required>
                    <option value="">Seleccione Médico</option>
                @foreach($medicos as $m)
                    <option value="{{ $m->id }}" {{ request('medico_id') == $m->id ? 'selected' : '' }}>
                        {{ $m->nombre }}
                    </option>
                @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <button class="btn btn-primary">
                    Buscar
                </button>
            </div>
        </div>
    </form>

    <!-- RESULTADOS -->

    @if(request('medico_id'))
    <div class="alert alert-info">
        Mostrando recetas de:
        <strong>
            {{ $medicos->where('id', request('medico_id'))->first()->nombre ?? '' }}
        </strong>
    </div>

    @endif
    @if(count($recetas) > 0)

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Fecha</th>
                <th>No. Receta</th>
                <th>Médico</th>
                <th>Paciente</th>
                <th>Establecimiento</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recetas as $r)
            <tr>
                <td>{{ $r->fecha }}</td>
                <td>{{ $r->numero_receta }}</td>
                <td>{{ $r->medico->nombre }}</td>
                <td>{{ $r->paciente->nombre }}</td>
                <td>{{ $r->medico->establecimiento->nombre ?? 'N/A' }}</td>
                <td>
                    <a href="{{ route('recetas.show', $r->id) }}" class="btn btn-info btn-sm">
                        Ver
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @endif

</div>

@endsection
