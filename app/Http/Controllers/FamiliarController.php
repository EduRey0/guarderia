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
            'DNI' => 'required|string|max:20|unique:familiares,DNI',
            'dir' => 'required|string|max:255',
            'id_parentezco' => 'required',
            'id_ninio' => 'required'
        ]);

        Familiar::create($data);

        return redirect()->route('familiares.index')
            ->with('success', 'Familiar registrado correctamente');
    }

    public function show($id)
    {
        $familiar = Familiar::findOrFail($id);
        return view('familiares.show', compact('familiar'));
    }

    public function edit($id)
    {
        $familiar = Familiar::findOrFail($id);
        return view('familiares.edit', compact('familiar'));
    }

    public function update(Request $request, $id)
    {
        $familiar = Familiar::findOrFail($id);

        $data = $request->validate([
            'id_persona' => 'required',
            'DNI' => 'required|string|max:20|unique:familiares,DNI,' . $id . ',id_fam',
            'dir' => 'required|string|max:255',
            'id_parentezco' => 'required',
            'id_ninio' => 'required'
        ]);

        $familiar->update($data);

        return redirect()->route('familiares.index')
            ->with('success', 'Familiar actualizado correctamente');
    }

    public function destroy($id)
    {
        $familiar = Familiar::findOrFail($id);
        $familiar->delete();

        return redirect()->route('familiares.index')
            ->with('success', 'Familiar eliminado correctamente');
    }
}