<?php

namespace App\Http\Controllers;

use App\Models\RegistroComida;
use Illuminate\Http\Request;

class RegistroComidaController extends Controller
{
    public function index()
    {
        $registros = RegistroComida::all();
        return view('registro_comidas.index', compact('registros'));
    }

    public function create()
    {
        return view('registro_comidas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_ninio' => 'required',
            'id_plato' => 'required',
            'fecha' => 'required|date',
            'cantidad' => 'required|numeric'
        ]);

        RegistroComida::create($data);

        return redirect()->route('registro_comidas.index')
            ->with('success', 'Registro de comida creado correctamente');
    }

    public function show(RegistroComida $registro_comida)
    {
        return view('registro_comidas.show', compact('registro_comida'));
    }

    public function edit(RegistroComida $registro_comida)
    {
        return view('registro_comidas.edit', compact('registro_comida'));
    }

    public function update(Request $request, RegistroComida $registro_comida)
    {
        $data = $request->validate([
            'id_ninio' => 'required',
            'id_plato' => 'required',
            'fecha' => 'required|date',
            'cantidad' => 'required|numeric'
        ]);

        $registro_comida->update($data);

        return redirect()->route('registro_comidas.index')
            ->with('success', 'Registro de comida actualizado correctamente');
    }

    public function destroy(RegistroComida $registro_comida)
    {
        $registro_comida->delete();

        return redirect()->route('registro_comidas.index')
            ->with('success', 'Registro de comida eliminado correctamente');
    }
}