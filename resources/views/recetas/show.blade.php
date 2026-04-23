@extends('layouts.app')

@section('content')

<div class="card shadow p-4">

    <!-- ENCABEZADO -->
    <div class="text-center mb-4">
        <h3 class="fw-bold">RECETA MÉDICA</h3>
        <hr>
    </div>

    <div class="row mb-3">
        <div class="col">
            <strong>Fecha:</strong> {{ $receta->fecha }}
        </div>
    </div>

    <div class="row mb-3">
             <div class="col">
            <strong>Establecimiento:</strong>
            {{ $receta->medico->establecimiento->nombre ?? 'N/A' }}
        </div>
    </div>


    <div class="row mb-3">
        <div class="col">
            <strong>Médico:</strong> {{ $receta->medico->nombre }}
        </div>
    </div>

    <div class="row mb-3">
        <div class="col">
            <strong>Paciente:</strong> {{ $receta->paciente->nombre }}
        </div>

        <div class="col text-mid">
            <strong>Edad:</strong> {{ $receta->paciente->edad }}
        </div>

    </div>

    <div class="row mb-4">
        <div class="col">
            <strong>N° Receta:</strong> {{ $receta->numero_receta }}
        </div>
    </div>

    <!-- TABLA MEDICAMENTOS -->
    <h5 class="mb-3">Medicamentos</h5>

    <table class="table table-bordered">
        <thead class="table-dark text-center">
            <tr>
                <th>Cantidad</th>
                <th>Medicamento</th>
                <th>Dosis</th>
                <th>Indicaciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($receta->detalles as $d)
            <tr>
                <td class="text-center">{{ $d->cantidad }}</td>
                <td>{{ $d->medicamento->nombre }}</td>
                <td>{{ $d->dosis }}</td>
                <td>{{ $d->indicaciones }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- FIRMA -->
    <div class="mt-5 text-center">
        <hr style="width: 300px; margin:auto;">
        <p><strong>Firma del Médico</strong></p>
    </div>

    <!-- BOTONES -->
    <div class="mt-4 text-end">
        <button onclick="window.print()" class="btn btn-secondary">
            🖨 Imprimir
        </button>

        <a href="{{ url()->previous() }}" class="btn btn-primary">
        Volver
        </a>
    </div>

</div>

@endsection
