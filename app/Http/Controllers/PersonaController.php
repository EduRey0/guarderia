<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    public function index()
    {
        $personas = Persona::all();
        return view('personas.index', compact('personas'));
    }

    public function create()
    {
        return view('personas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'ap' => 'required|string|max:100',
            'am' => 'required|string|max:100',
            'fecha_nac' => 'required|date'
        ]);

        Persona::create($data);

        return redirect()->route('personas.index')
            ->with('success', 'Persona registrada correctamente');
    }

    public function show(Persona $persona)
    {
        return view('personas.show', compact('persona'));
    }

    public function edit(Persona $persona)
    {
        return view('personas.edit', compact('persona'));
    }

    public function update(Request $request, Persona $persona)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'ap' => 'required|string|max:100',
            'am' => 'required|string|max:100',
            'fecha_nac' => 'required|date'
        ]);

        $persona->update($data);

        return redirect()->route('personas.index')
            ->with('success', 'Persona actualizada correctamente');
    }

    public function destroy(Persona $persona)
    {
        $persona->delete();

        return redirect()->route('personas.index')
            ->with('success', 'Persona eliminada correctamente');
    }
}