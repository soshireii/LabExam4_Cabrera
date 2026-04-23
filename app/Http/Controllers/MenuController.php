<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::query();

        if ($request->filled('search')) {
            $query->where('rice_name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category') && $request->category !== 'All') {
            $query->where('category', $request->category);
        }

        $menus = $query->get();

        return view('menu', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rice_name' => 'required|string|max:255',
            'category'  => 'required|string',
            'price'     => 'required|numeric|min:0',
            'stock'     => 'required|integer|min:0',
        ]);

        Menu::create($request->only(['rice_name', 'category', 'price', 'stock']));

        return redirect()->route('menu.index')->with('success', 'Menu item added successfully.');
    }
    
    public function edit(Menu $menu)
    {
        return view('menu-edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'rice_name' => 'required|string|max:255',
            'category'  => 'required|string',
            'price'     => 'required|numeric|min:0',
            'stock'     => 'required|integer|min:0',
        ]);

        $menu->update($request->only(['rice_name', 'category', 'price', 'stock']));

        return redirect()->route('menu.index')->with('success', 'Menu item updated successfully.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('menu.index')->with('success', 'Menu item deleted successfully.');
    }
}