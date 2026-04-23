<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicamento;

class MedicamentoController extends Controller
{
    public function index()
    {
        $medicamentos = Medicamento::all();
        return view('medicamentos.index', compact('medicamentos'));
    }

    public function create()
    {
        return view('medicamentos.create');
    }

    public function store(Request $request)
    {
        Medicamento::create($request->all());
        return redirect()->route('medicamentos.index');
    }

    public function show($id)
    {
        $medicamento = Medicamento::findOrFail($id);
        return view('medicamentos.show', compact('medicamento'));
    }

    public function edit($id)
    {
        $medicamento = Medicamento::findOrFail($id);
        return view('medicamentos.edit', compact('medicamento'));
    }

    public function update(Request $request, $id)
    {
        Medicamento::findOrFail($id)->update($request->all());
        return redirect()->route('medicamentos.index');
    }

    public function destroy($id)
    {
        Medicamento::findOrFail($id)->delete();
        return redirect()->route('medicamentos.index');
    }
}
