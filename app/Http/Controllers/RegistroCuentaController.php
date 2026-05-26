<?php

namespace App\Http\Controllers;

use App\Models\RegistroCuenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistroCuentaController extends Controller
{
    public function index()
    {
        $registros = DB::table('registro_cuentas')
            ->join('familiares', 'registro_cuentas.id_fam', '=', 'familiares.id_fam')
            ->join('personas', 'familiares.id_persona', '=', 'personas.id_persona')
            ->select(
                'registro_cuentas.*',
                'personas.nom as familiar_nom',
                'personas.ap as familiar_ap',
                'personas.am as familiar_am'
            )
            ->get();

        return view('registro_cuentas.index', compact('registros'));
    }

    public function create()
    {
        return view('registro_cuentas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_fam' => 'required',
            'cuenta' => 'required|string|max:100'
        ]);

        RegistroCuenta::create($data);

        return redirect()->route('registro_cuentas.index')
            ->with('success', 'Registro de cuenta creado correctamente');
    }

    public function show(RegistroCuenta $registro_cuenta)
    {
        return view('registro_cuentas.show', compact('registro_cuenta'));
    }

    public function edit(RegistroCuenta $registro_cuenta)
    {
        return view('registro_cuentas.edit', compact('registro_cuenta'));
    }

    public function update(Request $request, RegistroCuenta $registro_cuenta)
    {
        $data = $request->validate([
            'id_fam' => 'required',
            'cuenta' => 'required|string|max:100'
        ]);

        $registro_cuenta->update($data);

        return redirect()->route('registro_cuentas.index')
            ->with('success', 'Registro de cuenta actualizado correctamente');
    }

    public function destroy(RegistroCuenta $registro_cuenta)
    {
        $registro_cuenta->delete();

        return redirect()->route('registro_cuentas.index')
            ->with('success', 'Registro de cuenta eliminado correctamente');
    }
}