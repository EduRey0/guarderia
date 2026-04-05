<?php

namespace App\Http\Controllers;

use App\Models\Abono;
use Illuminate\Http\Request;

class AbonoController extends Controller
{
    public function index()
    {
        $abonos = Abono::all();
        return view('abonos.index', compact('abonos'));
    }

    public function create()
    {
        return view('abonos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cantidad' => 'required|numeric',
            'fecha' => 'required|date',
            'id_regcuenta' => 'required'
        ]);

        Abono::create($data);

        return redirect()->route('abonos.index')
            ->with('success', 'Abono registrado correctamente');
    }

    public function show(Abono $abono)
    {
        return view('abonos.show', compact('abono'));
    }

    public function edit(Abono $abono)
    {
        return view('abonos.edit', compact('abono'));
    }

    public function update(Request $request, Abono $abono)
    {
        $data = $request->validate([
            'cantidad' => 'required|numeric',
            'fecha' => 'required|date',
            'id_regcuenta' => 'required'
        ]);

        $abono->update($data);

        return redirect()->route('abonos.index')
            ->with('success', 'Abono actualizado correctamente');
    }

    public function destroy(Abono $abono)
    {
        $abono->delete();

        return redirect()->route('abonos.index')
            ->with('success', 'Abono eliminado correctamente');
    }
}