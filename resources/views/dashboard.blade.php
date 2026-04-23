@extends('layouts.app')

@section('content')

<h2 class="mb-4 fw-bold">Panel de Administración</h2>

<div class="row">

    <!-- Pacientes -->
    <div class="col-md-4 mb-4">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-people fs-1 text-primary"></i>
                <h5 class="mt-2">Pacientes</h5>
                <a href="{{ route('pacientes.index') }}" class="btn btn-primary mt-2">Entrar</a>
            </div>
        </div>
    </div>

    <!-- Médicos -->
    <div class="col-md-4 mb-4">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-person-badge fs-1 text-info"></i>
                <h5 class="mt-2">Médicos</h5>
                <a href="{{ route('medicos.index') }}" class="btn btn-info mt-2">Entrar</a>
            </div>
        </div>
    </div>

    <!-- Medicamentos -->
    <div class="col-md-4 mb-4">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-capsule fs-1 text-warning"></i>
                <h5 class="mt-2">Medicamentos</h5>
                <a href="{{ route('medicamentos.index') }}" class="btn btn-warning mt-2">Entrar</a>
            </div>
        </div>
    </div>

    <!-- Establecimientos -->
    <div class="col-md-4 mb-4">
        <div class="card shadow border-0 text-center">
            <div class="card-body">
                <i class="bi bi-hospital fs-1 text-secondary"></i>
                <h5 class="mt-2">Establecimientos</h5>
                <a href="{{ route('establecimientos.index') }}" class="btn btn-secondary mt-2">Entrar</a>
            </div>
        </div>
    </div>

    <!-- Recetas -->
    <div class="col-md-4 mb-4">
        <div class="card shadow border-0 text-center border-success">
            <div class="card-body">
                <i class="bi bi-file-earmark-medical fs-1 text-success"></i>
                <h5 class="mt-2">Recetas</h5>
                <a href="{{ route('recetas.index') }}" class="btn btn-success mt-2">Entrar</a>
            </div>
        </div>
    </div>

    <!-- Reporte -->
    <div class="col-md-4 mb-4">
    <div class="card shadow border-0 text-center border-dark">
        <div class="card-body">

            <i class="bi bi-bar-chart-line fs-1 text-dark"></i>

            <h5 class="mt-2">Reportes</h5>

            <a href="{{ route('reportes.recetas') }}" target="_blank" class="btn btn-dark mt-2">
                Ver Reporte
            </a>

        </div>
    </div>
</div>

</div>

@endsection
