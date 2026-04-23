<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medico;
use App\Models\Establecimiento;

class MedicoController extends Controller
{
    public function index()
    {
        $medicos = Medico::with('establecimiento')->get();
        return view('medicos.index', compact('medicos'));
    }

    public function create()
    {
        $establecimientos = Establecimiento::all();
        return view('medicos.create', compact('establecimientos'));
    }

    public function store(Request $request)
    {
        Medico::create($request->all());
        return redirect()->route('medicos.index');
    }

    public function show($id)
    {
        $medico = Medico::findOrFail($id);
        return view('medicos.show', compact('medico'));
    }

    public function edit($id)
    {
        $medico = Medico::findOrFail($id);
        $establecimientos = Establecimiento::all();

        return view('medicos.edit', compact('medico', 'establecimientos'));
    }

    public function update(Request $request, $id)
    {
        Medico::findOrFail($id)->update($request->all());
        return redirect()->route('medicos.index');
    }

    public function destroy($id)
    {
        Medico::findOrFail($id)->delete();
        return redirect()->route('medicos.index');
    }
}
