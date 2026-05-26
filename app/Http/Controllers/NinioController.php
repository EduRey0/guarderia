<?php

namespace App\Http\Controllers;

use App\Models\Ninio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NinioController extends Controller
{
    public function index()
    {
        $ninios = DB::table('ninios')
            ->join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->join('centros', 'ninios.id_centro', '=', 'centros.id_centro')
            ->select(
                'ninios.*',
                'personas.nom as persona_nom',
                'personas.ap as persona_ap',
                'personas.am as persona_am',
                'centros.nom as centro'
            )
            ->get();

        return view('ninios.index', compact('ninios'));
    }

    public function create()
    {
        return view('ninios.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'matricula' => 'required|string|max:50',
            'fecha' => 'required|date',
            'id_persona' => 'required',
            'id_centro' => 'required'
        ]);

        Ninio::create($data);

        return redirect()->route('ninios.index')
            ->with('success', 'Niño registrado correctamente');
    }

    public function show(Ninio $ninio)
    {
        return view('ninios.show', compact('ninio'));
    }

    public function edit(Ninio $ninio)
    {
        return view('ninios.edit', compact('ninio'));
    }

    public function update(Request $request, Ninio $ninio)
    {
        $data = $request->validate([
            'matricula' => 'required|string|max:50',
            'fecha' => 'required|date',
            'id_persona' => 'required',
            'id_centro' => 'required'
        ]);

        $ninio->update($data);

        return redirect()->route('ninios.index')
            ->with('success', 'Niño actualizado correctamente');
    }

    public function destroy(Ninio $ninio)
    {
        $ninio->delete();

        return redirect()->route('ninios.index')
            ->with('success', 'Niño eliminado correctamente');
    }
}