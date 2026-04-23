<?php

namespace App\Http\Controllers;

use App\Models\Medicamento;
use Illuminate\Http\Request;
use App\Models\Receta;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\DetalleReceta;
use Illuminate\Validation\Rule;


class RecetaController extends Controller
{
    public function index()
    {
        $recetas = Receta::with('medico', 'paciente','medico.establecimiento')->get();
        return view('recetas.index', compact('recetas'));
    }

    public function create()
    {
        $medicos = Medico::all();
        $pacientes = Paciente::all();
        $medicamentos = Medicamento::all();

        return view('recetas.create', compact('medicos', 'pacientes','medicamentos'));
    }

    public function store(Request $request)
    {
        // VALIDACIÓN
       $request->validate([
            'fecha' => 'required',
            'numero_receta' => 'required|unique:recetas,numero_receta',
            'medico_id' => 'required',
            'paciente_id' => 'required',
            ], [
            'numero_receta.unique' => 'Este número de receta ya está ocupado'
        ]);

        // Crear receta
        $receta = Receta::create([
            'fecha' => $request->fecha,
            'numero_receta' => $request->numero_receta,
            'medico_id' => $request->medico_id,
            'paciente_id' => $request->paciente_id,
        ]);

        // Guardar medicamentos
        foreach ($request->medicamentos as $med) {

            if (
                isset($med['medicamento_id']) &&
                $med['medicamento_id'] != '' &&
                isset($med['cantidad']) &&
                $med['cantidad'] != ''
            ) {

                DetalleReceta::create([
                    'receta_id' => $receta->id,
                    'medicamento_id' => $med['medicamento_id'],
                    'cantidad' => $med['cantidad'],
                    'dosis' => $med['dosis'] ?? null,
                    'indicaciones' => $med['indicaciones'] ?? null,
                ]);
            }
        }

        return redirect()->route('recetas.index')
                         ->with('success', 'Receta creada correctamente');
    }

    public function show($id)
    {
        $receta = Receta::with('detalles.medicamento','medico.establecimiento','paciente')
                        ->findOrFail($id);

        return view('recetas.show', compact('receta'));
    }

    public function edit($id)
    {
        $receta = Receta::with('detalles')->findOrFail($id);

        $medicos = Medico::all();
        $pacientes = Paciente::all();
        $medicamentos = Medicamento::all();

        return view('recetas.edit', compact('receta','medicos','pacientes','medicamentos'));
    }

    public function update(Request $request, $id)
    {
         $request->validate([
        'numero_receta' => [
        'required',
            Rule::unique('recetas')->ignore($id)
            ],
        ]);


        $receta = Receta::findOrFail($id);

        $receta->update([
            'fecha' => $request->fecha,
            'numero_receta' => $request->numero_receta,
            'medico_id' => $request->medico_id,
            'paciente_id' => $request->paciente_id,
        ]);


        DetalleReceta::where('receta_id', $receta->id)->delete();

        foreach ($request->medicamentos as $med) {

            if (
                isset($med['medicamento_id']) &&
                $med['medicamento_id'] != '' &&
                isset($med['cantidad']) &&
                $med['cantidad'] != ''
            ) {

                DetalleReceta::create([
                    'receta_id' => $receta->id,
                    'medicamento_id' => $med['medicamento_id'],
                    'cantidad' => $med['cantidad'],
                    'dosis' => $med['dosis'] ?? null,
                    'indicaciones' => $med['indicaciones'] ?? null,
                ]);
            }
        }

        return redirect()->route('recetas.index')
                         ->with('success', 'Receta actualizada');
    }

    public function destroy($id)
    {
        Receta::findOrFail($id)->delete();
        return redirect()->route('recetas.index');
    }
}
