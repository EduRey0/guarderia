<?php

namespace App\Http\Controllers;

use App\Models\Familiar;
use Illuminate\Http\Request;

class FamiliarController extends Controller
{
    public function index()
    {
        $familiares = Familiar::all();
        return view('familiares.index', compact('familiares'));
    }

    public function create()
    {
        return view('familiares.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_persona' => 'required',
            'DNI' => 'required|string|max:20',
            'dir' => 'required|string|max:255',
            'id_parentezco' => 'required',
            'id_ninio' => 'required'
        ]);

        Familiar::create($data);

        return redirect()->route('familiares.index')
            ->with('success', 'Familiar registrado correctamente');
    }

    public function show(Familiar $familiar)
    {
        return view('familiares.show', compact('familiar'));
    }

    public function edit(Familiar $familiar)
    {
        return view('familiares.edit', compact('familiar'));
    }

    public function update(Request $request, Familiar $familiar)
    {
        $data = $request->validate([
            'id_persona' => 'required',
            'DNI' => 'required|string|max:20',
            'dir' => 'required|string|max:255',
            'id_parentezco' => 'required',
            'id_ninio' => 'required'
        ]);

        $familiar->update($data);

        return redirect()->route('familiares.index')
            ->with('success', 'Familiar actualizado correctamente');
    }

    public function destroy(Familiar $familiar)
    {
        $familiar->delete();

        return redirect()->route('familiares.index')
            ->with('success', 'Familiar eliminado correctamente');
    }
}