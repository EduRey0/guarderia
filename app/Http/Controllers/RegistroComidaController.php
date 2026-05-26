<?php

namespace App\Http\Controllers;

use App\Models\RegistroComida;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistroComidaController extends Controller
{
    public function index()
    {
        $registros = DB::table('registro_comidas')

            ->join('ninios', 'registro_comidas.id_ninio', '=', 'ninios.id_ninio')

            ->join('personas', 'ninios.id_persona', '=', 'personas.id_persona')

            ->join('platos', 'registro_comidas.id_plato', '=', 'platos.id_plato')

            ->select(
                'registro_comidas.*',

                'personas.nom as ninio_nom',
                'personas.ap as ninio_ap',
                'personas.am as ninio_am',

                'platos.nombre as plato'
            )

            ->get();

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