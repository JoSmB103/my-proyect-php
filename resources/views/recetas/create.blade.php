@extends('layouts.app')

@section('content')

<h2 class="mb-4">Nueva Receta</h2>

<form action="{{ route('recetas.store') }}" method="POST">
@csrf

<div class="row mb-3">
    <div class="col">
        <input type="date" name="fecha" class="form-control" required>
    </div>

    <div class="col">
        <input type="text" name="numero_receta" placeholder="Número Receta" class="form-control" required>
        @error('numero_receta')
            <div class="text-danger">
                {{ $message }}
            </div>
        @enderror
    </div>
</div>

<div class="row mb-3">
    <div class="col">
        <select name="medico_id" class="form-control" required>
            <option value="">Seleccione Médico</option>
            @foreach($medicos as $m)
                <option value="{{ $m->id }}">{{ $m->nombre }}</option>
            @endforeach
        </select>
    </div>

    <div class="col">
        <select name="paciente_id" class="form-control" required>
            <option value="">Seleccione Paciente</option>
            @foreach($pacientes as $p)
                <option value="{{ $p->id }}">{{ $p->nombre }}</option>
            @endforeach
        </select>
    </div>
</div>

<hr>

<h4>Medicamentos</h4>

<table class="table table-bordered" id="tablaMedicamentos">
    <thead class="table-dark">
        <tr>
            <th>Medicamento</th>
            <th>Cantidad</th>
            <th>Dosis</th>
            <th>Indicaciones</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>
                <select name="medicamentos[0][medicamento_id]" class="form-control" required>
                    <option value="">Seleccione medicamento</option>
                    @foreach($medicamentos as $med)
                        <option value="{{ $med->id }}">{{ $med->nombre }}</option>
                    @endforeach
                </select>
            </td>

            <td>
                <input type="text" name="medicamentos[0][cantidad]" class="form-control" required>
            </td>

            <td>
                <input type="text" name="medicamentos[0][dosis]" class="form-control">
            </td>

            <td>
                <input type="text" name="medicamentos[0][indicaciones]" class="form-control">
            </td>

            <td>
                <button type="button" class="btn btn-danger btn-sm" onclick="eliminarFila(this)">X</button>
            </td>
        </tr>
    </tbody>
</table>

<button type="button" class="btn btn-primary mb-3" onclick="agregarFila()">
    + Agregar Medicamento
</button>

<br>

<button type="submit" class="btn btn-success">Guardar Receta</button>

</form>

@endsection

<script>
let index = 1;

function agregarFila() {
    let tabla = document.querySelector("#tablaMedicamentos tbody");

    let fila = `
    <tr>
        <td>
            <select name="medicamentos[${index}][medicamento_id]" class="form-control" required>
                <option value="">Seleccione medicamento</option>
                @foreach($medicamentos as $med)
                    <option value="{{ $med->id }}">{{ $med->nombre }}</option>
                @endforeach
            </select>
        </td>

        <td><input type="text" name="medicamentos[${index}][cantidad]" class="form-control" required></td>
        <td><input type="text" name="medicamentos[${index}][dosis]" class="form-control"></td>
        <td><input type="text" name="medicamentos[${index}][indicaciones]" class="form-control"></td>

        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="eliminarFila(this)">X</button>
        </td>
    </tr>
    `;

    tabla.insertAdjacentHTML('beforeend', fila);
    index++;
}

function eliminarFila(btn) {
    btn.closest('tr').remove();
}
</script>
