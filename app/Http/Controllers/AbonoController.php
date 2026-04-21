<?php

namespace App\Http\Controllers;

use App\Models\Abono;
use Illuminate\Http\Request;

class AbonoController extends Controller
{
    public function index()
    {
       $abonos=Abono::join('registro_cuentas', 'abonos.id_regcuenta', 'registro_cuentas.id_regcuenta')
        ->join('familiares','registro_cuentas.id_fam','familiares.id_fam')
        ->join('ninios','familiares.id_ninio','ninios.id_ninio')
        ->join('personas','ninios.id_persona','personas.id_persona')
        ->join('personas as personas_tutor','familiares.id_persona','personas_tutor.id_persona')
        ->select('abonos.id_abono','abonos.cantidad', 'abonos.fecha', 'personas.nom AS nombre_ninio', 'personas_tutor.nom AS nombre_familiar', 'registro_cuentas.cuenta')
        ->get();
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