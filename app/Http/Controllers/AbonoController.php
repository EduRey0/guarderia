<?php

namespace App\Http\Controllers;

use App\Models\Abono;
use Illuminate\Http\Request;

class AbonoController extends Controller
{
    public function index()
    {
        $abonos =Abono::join("registro_cuentas","registro_cuentas.id_regcuenta","abonos.id_regcuenta")
        ->join("familiares","familiares.id_fam","registro_cuentas.id_fam")
        ->join("ninios","ninios.id_ninio","familiares.id_ninio")
        ->join("personas","personas.id_per","ninios.id_persona")
        ->select("abonos.id_abono","abonos.cantidad","abonos.fecha","registro_cuentas.cuenta")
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