@extends('layouts.app')

@section('content')

<h2 class="mb-4">Editar Receta</h2>

<form action="{{ route('recetas.update', $receta->id) }}" method="POST">
@csrf
@method('PUT')

<div class="row mb-3">
    <div class="col">
        <label>Fecha</label>
        <input type="date" name="fecha" value="{{ $receta->fecha }}" class="form-control" required>
    </div>

    <div class="col">
        <label>Número Receta</label>
        <input type="text" name="numero_receta" value="{{ $receta->numero_receta }}" class="form-control" required>
    </div>
</div>

<div class="row mb-3">
    <div class="col">
        <label>Médico</label>
        <select name="medico_id" class="form-control" required>
            @foreach($medicos as $m)
                <option value="{{ $m->id }}"
                    {{ $m->id == $receta->medico_id ? 'selected' : '' }}>
                    {{ $m->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col">
        <label>Paciente</label>
        <select name="paciente_id" class="form-control" required>
            @foreach($pacientes as $p)
                <option value="{{ $p->id }}"
                    {{ $p->id == $receta->paciente_id ? 'selected' : '' }}>
                    {{ $p->nombre }}
                </option>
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

        @foreach($receta->detalles as $i => $d)
        <tr>
            <td>
                <select name="medicamentos[{{ $i }}][medicamento_id]" class="form-control">
                    @foreach($medicamentos as $med)
                        <option value="{{ $med->id }}"
                            {{ $med->id == $d->medicamento_id ? 'selected' : '' }}>
                            {{ $med->nombre }}
                        </option>
                    @endforeach
                </select>
            </td>

            <td>
                <input type="text" name="medicamentos[{{ $i }}][cantidad]"
                       value="{{ $d->cantidad }}" class="form-control">
            </td>

            <td>
                <input type="text" name="medicamentos[{{ $i }}][dosis]"
                       value="{{ $d->dosis }}" class="form-control">
            </td>

            <td>
                <input type="text" name="medicamentos[{{ $i }}][indicaciones]"
                       value="{{ $d->indicaciones }}" class="form-control">
            </td>

            <td>
                <button type="button" class="btn btn-danger btn-sm" onclick="eliminarFila(this)">
                    X
                </button>
            </td>
        </tr>
        @endforeach

    </tbody>
</table>

<button type="button" class="btn btn-primary mb-3" onclick="agregarFila()">
    + Agregar Medicamento
</button>

<br>

<button type="submit" class="btn btn-warning">Actualizar Receta</button>

</form>

@endsection

<script>
let index = {{ count($receta->detalles) }};

function agregarFila() {
    let tabla = document.querySelector("#tablaMedicamentos tbody");

    let fila = `
    <tr>
        <td>
            <select name="medicamentos[${index}][medicamento_id]" class="form-control">
                @foreach($medicamentos as $med)
                    <option value="{{ $med->id }}">{{ $med->nombre }}</option>
                @endforeach
            </select>
        </td>

        <td><input type="text" name="medicamentos[${index}][cantidad]" class="form-control"></td>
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
