<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cita;

class CitasController extends Controller
{
    public function index()
    {
        $citas = Cita::all();   // 👈 Usa el modelo correcto
        return view('citas.index', compact('citas'));
    }

    public function create()
    {
        return view('citas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',   // 👈 Cambié datetime por date
            'motivo' => 'required|string',
            'agente' => 'required|string|max:255',
        ]);

        Cita::create($request->all());

        return redirect()->route('citas.index')->with('success', 'Tu cita ha sido agendada con éxito.');
    }

    public function edit($id)
    {
        $cita = Cita::findOrFail($id);
        return view('citas.edit', compact('cita'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'fecha' => 'required|date',
            'motivo' => 'required|string',
            'agente' => 'required|string|max:255',
        ]);

        $cita = Cita::findOrFail($id);
        $cita->update($request->all());

        return redirect()->route('citas.index')->with('success', 'La cita ha sido actualizada.');
    }

    public function destroy($id)
    {
        $cita = Cita::findOrFail($id);
        $cita->delete();

        return redirect()->route('citas.index')->with('success', 'La cita ha sido eliminada.');
    }
}
