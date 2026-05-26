<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Plato;
use App\Models\Ingrediente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function index()
    {
        $menus = DB::table('menus')
            ->join('platos', 'menus.id_plato', '=', 'platos.id_plato')
            ->join('ingredientes', 'menus.id_ingrediente', '=', 'ingredientes.id_ingrediente')
            ->select(
                'menus.*',
                'platos.nombre as plato',
                'ingredientes.nombre as ingrediente'
            )
            ->get();

        return view('menus.index', compact('menus'));
    }

    public function create()
    {
        $platos = Plato::all();
        $ingrediente = Ingrediente::all();

        return view('menus.create', compact('platos', 'ingrediente'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_plato' => 'required',
            'id_ingrediente' => 'required'
        ]);

        Menu::create($data);

        return redirect()->route('menus.index')
            ->with('success', 'Menú registrado correctamente');
    }

    public function show(Menu $menu)
    {
        return view('menus.show', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        return view('menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'id_plato' => 'required',
            'id_ingrediente' => 'required'
        ]);

        $menu->update($data);

        return redirect()->route('menus.index')
            ->with('success', 'Menú actualizado correctamente');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('menus.index')
            ->with('success', 'Menú eliminado correctamente');
    }
}