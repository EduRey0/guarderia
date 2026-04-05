<?php

namespace App\Http\Controllers;

use App\Models\Plato;
use Illuminate\Http\Request;

class PlatoController extends Controller
{
    public function index()
    {
        $platos = Plato::all();
        return view('platos.index', compact('platos'));
    }

    public function create()
    {
        return view('platos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'precio' => 'required|numeric'
        ]);

        Plato::create($data);

        return redirect()->route('platos.index')
            ->with('success', 'Plato registrado correctamente');
    }

    public function show(Plato $plato)
    {
        return view('platos.show', compact('plato'));
    }

    public function edit(Plato $plato)
    {
        return view('platos.edit', compact('plato'));
    }

    public function update(Request $request, Plato $plato)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100',
            'precio' => 'required|numeric'
        ]);

        $plato->update($data);

        return redirect()->route('platos.index')
            ->with('success', 'Plato actualizado correctamente');
    }

    public function destroy(Plato $plato)
    {
        $plato->delete();

        return redirect()->route('platos.index')
            ->with('success', 'Plato eliminado correctamente');
    }
}