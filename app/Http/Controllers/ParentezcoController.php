<?php

namespace App\Http\Controllers;

use App\Models\Parentezco;
use Illuminate\Http\Request;

class ParentezcoController extends Controller
{
    public function index()
    {
        $parentescos = Parentezco::all();
        return view('parentescos.index', compact('parentescos'));
    }

    public function create()
    {
        return view('parentescos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:100'
        ]);

        Parentezco::create($data);

        return redirect()->route('parentescos.index')
            ->with('success', 'Parentezco registrado correctamente');
    }

    public function show(Parentezco $parentezco)
    {
        return view('parentescos.show', compact('parentezco'));
    }

   public function edit($id)
    {
        $parentezco = Parentezco::findOrFail($id);
        return view('parentescos.edit', compact('parentezco', 'id'));
    }

    public function update(Request $request, $id)
    {
        $parentezco = Parentezco::findOrFail($id);
        $parentezco->update($request->all());

        return redirect()->route('parentescos.index');
    }

    public function destroy(Parentezco $parentezco)
    {
        $parentezco->delete();

        return redirect()->route('parentescos.index')
            ->with('success', 'Parentezco eliminado correctamente');
    }
}