<?php

namespace App\Http\Controllers;

use App\Models\CentroEducativo;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class CentroEducativoController extends Controller
{
    public function index()
    {
        $centros = CentroEducativo::all();
        return view('centro_educativo.index', compact('centros'));
    }

    public function create()
    {
        return view('centro_educativo.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'costo' => 'required|numeric'
        ]);

        CentroEducativo::create($data);

        return redirect()->route('centro_educativo.index')
            ->with('success', 'Centro educativo registrado correctamente');
    }

    public function show(CentroEducativo $centro_educativo)
    {
        return view('centro_educativo.show', compact('centro_educativo'));
    }

    public function edit(CentroEducativo $centro_educativo)
    {
        return view('centro_educativo.edit', compact('centro_educativo'));
    }

    public function update(Request $request, CentroEducativo $centro_educativo)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'costo' => 'required|numeric'
        ]);

        $centro_educativo->update($data);

        return redirect()->route('centro_educativo.index')
            ->with('success', 'Centro educativo actualizado correctamente');
    }

    public function destroy(CentroEducativo $centro_educativo)
    {
        try {
            $centro_educativo->delete();

            return redirect()->route('centro_educativo.index')
                ->with('success', 'Centro educativo eliminado correctamente');

        } catch (QueryException $e) {
            return redirect()->route('centro_educativo.index')
                ->with('error', 'No se puede eliminar este centro educativo porque tiene niños o registros relacionados.');
        }
    }
}