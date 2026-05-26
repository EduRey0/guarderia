<?php

namespace App\Http\Controllers;

use App\Models\Familiar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FamiliarController extends Controller
{
    public function index()
    {
        $familiares = DB::table('familiares')
        ->join('personas as persona_familiar', 'familiares.id_persona', '=', 'persona_familiar.id_persona')
        ->join('parentezcos', 'familiares.id_parentezco', '=', 'parentezcos.id_parentezco')
        ->join('ninios', 'familiares.id_ninio', '=', 'ninios.id_ninio')
        ->join('personas as persona_ninio', 'ninios.id_persona', '=', 'persona_ninio.id_persona')
        ->select(
            'familiares.*',
            'persona_familiar.nom as familiar_nom',
            'persona_familiar.ap as familiar_ap',
            'persona_familiar.am as familiar_am',
            'parentezcos.nombre as parentesco',
            'persona_ninio.nom as ninio_nom',
            'persona_ninio.ap as ninio_ap',
            'persona_ninio.am as ninio_am'
        )
        ->get();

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