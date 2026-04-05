<?php

namespace App\Http\Controllers;

use App\Models\BajaNino;
use Illuminate\Http\Request;

class BajaNinoController extends Controller
{
    public function index()
    {
        $baja_ninios = BajaNino::all();
        return view('baja_ninios.index', compact('baja_ninios'));
    }

    public function create()
    {
        return view('baja_ninios.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_ninio' => 'required',
            'motivo' => 'required|string|max:255',
            'fecha' => 'required|date'
        ]);

        BajaNino::create($data);

        return redirect()->route('baja_ninios.index')
            ->with('success', 'Baja registrada correctamente');
    }

    public function show(BajaNino $baja_ninio)
    {
        return view('baja_ninios.show', compact('baja_ninio'));
    }

    public function edit(BajaNino $baja_ninio)
    {
        return view('baja_ninios.edit', compact('baja_ninio'));
    }

    public function update(Request $request, BajaNino $baja_ninio)
    {
        $data = $request->validate([
            'id_ninio' => 'required',
            'motivo' => 'required|string|max:255',
            'fecha' => 'required|date'
        ]);

        $baja_ninio->update($data);

        return redirect()->route('baja_ninios.index')
            ->with('success', 'Baja actualizada correctamente');
    }

    public function destroy(BajaNino $baja_ninio)
    {
        $baja_ninio->delete();

        return redirect()->route('baja_ninios.index')
            ->with('success', 'Baja eliminada correctamente');
    }
}