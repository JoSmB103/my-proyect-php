<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Establecimiento;

class EstablecimientoController extends Controller
{
    public function index()
    {
        $establecimientos = Establecimiento::all();
        return view('establecimientos.index', compact('establecimientos'));
    }

    public function create()
    {
        return view('establecimientos.create');
    }

    public function store(Request $request)
    {
        Establecimiento::create($request->all());
        return redirect()->route('establecimientos.index');
    }

    public function show($id)
    {
        $establecimiento = Establecimiento::findOrFail($id);
        return view('establecimientos.show', compact('establecimiento'));
    }

    public function edit($id)
    {
        $establecimiento = Establecimiento::findOrFail($id);
        return view('establecimientos.edit', compact('establecimiento'));
    }

    public function update(Request $request, $id)
    {
        Establecimiento::findOrFail($id)->update($request->all());
        return redirect()->route('establecimientos.index');
    }

    public function destroy($id)
    {
        Establecimiento::findOrFail($id)->delete();
        return redirect()->route('establecimientos.index');
    }
}
