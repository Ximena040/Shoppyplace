<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vivienda;

class ViviendaController extends Controller
{
    public function index()
    {
        $viviendas = Vivienda::all();
        return view('viviendas.index', compact('viviendas'));
    }

    public function create()
    {
        return view('viviendas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'precio' => 'required|numeric',
            'descripcion' => 'required|string',
            'propietario' => 'required|string|max:255',
        ]);

        Vivienda::create($request->all());

        return redirect()->route('viviendas.index')->with('success', 'Vivienda registrada con éxito.');
    }

    public function edit($id)
    {
        $vivienda = Vivienda::findOrFail($id);
        return view('viviendas.edit', compact('vivienda'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'precio' => 'required|numeric',
            'descripcion' => 'required|string',
            'propietario' => 'required|string|max:255',
        ]);

        $vivienda = Vivienda::findOrFail($id);
        $vivienda->update($request->all());

        return redirect()->route('viviendas.index')->with('success', 'Vivienda actualizada con éxito.');
    }

    public function destroy($id)
    {
        $vivienda = Vivienda::findOrFail($id);
        $vivienda->delete();

        return redirect()->route('viviendas.index')->with('success', 'Vivienda eliminada con éxito.');
    }
}
