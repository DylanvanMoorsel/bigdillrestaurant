<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::all();
        return view('menu.index', compact('menuItems'));
    }

    public function create()
    {
        return view('menu.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'naam'        => 'required|string|max:255',
            'omschrijving'=> 'required|string',
            'prijs'       => 'required|numeric|min:0',
            'categorie'   => 'required|string|max:255',
        ]);

        MenuItem::create($request->all());
        return redirect()->route('menu.index')->with('success', 'Gerecht toegevoegd!');
    }

    public function edit(MenuItem $menu)
    {
        return view('menu.edit', compact('menu'));
    }

    public function update(Request $request, MenuItem $menu)
    {
        $request->validate([
            'naam'        => 'required|string|max:255',
            'omschrijving'=> 'required|string',
            'prijs'       => 'required|numeric|min:0',
            'categorie'   => 'required|string|max:255',
        ]);

        $menu->update($request->all());
        return redirect()->route('menu.index')->with('success', 'Gerecht bijgewerkt!');
    }

    public function destroy(MenuItem $menu)
    {
        $menu->delete();
        return redirect()->route('menu.index')->with('success', 'Gerecht verwijderd!');
    }
}
