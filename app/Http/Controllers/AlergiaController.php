<?php

namespace App\Http\Controllers;

use App\Models\Alergia;
use Illuminate\Http\Request;

class AlergiaController extends Controller
{
    public function index()
    {
       $alergias=Alergia::join('ingredientes','alergias.id_ingrediente','ingredientes.id_ingrediente')
        ->join('ninios','alergias.id_ninio','ninios.id_ninio')
        ->join('personas','ninios.id_persona','personas.id_persona')
        ->select('alergias.id_alergia','ingredientes.nombre AS nombre_ingrediente','personas.nom AS nombre_ninio')
        ->get();
        return view('alergias.index', compact('alergias'));
    }

    public function create()
    {
        return view('alergias.create');
    }

   public function store(Request $request)
{
    $data = $request->validate([
        'id_ingrediente' => 'required',
        'id_ninio' => 'required'
    ]);

    Alergia::create($data);

    return redirect()->route('alergias.index')
        ->with('success', 'Alergia registrada correctamente');
}

    public function show(Alergia $alergia)
    {
        return view('alergias.show', compact('alergia'));
    }

    public function edit(Alergia $alergia)
    {
        return view('alergias.edit', compact('alergia'));
    }

    public function update(Request $request, Alergia $alergia)
    {
        $data = $request->validate([
            'id_ingrediente' => 'required',
            'id_ninio' => 'required'
        ]);

        $alergia->update($data);

        return redirect()->route('alergias.index')
            ->with('success', 'Alergia actualizada correctamente');
    }

    public function destroy(Alergia $alergia)
    {
        $alergia->delete();

        return redirect()->route('alergias.index')
            ->with('success', 'Alergia eliminada correctamente');
    }
}