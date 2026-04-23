<?php

namespace App\Http\Controllers;

use App\Models\TopMenu;
use Illuminate\Http\Request;

class TopMenuController extends Controller
{
    // PUBLIC — get dishes
    public function index()
    {
        return response()->json([
            'top_menus' => TopMenu::where('is_active', true)->latest()->get()
        ]);
    }

    // ADMIN — create dish
    public function store(Request $request)
    {
        $data = $request->validate([
            'image'       => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category'    => 'required|string|max:100',
            'is_active'   => 'boolean',
        ]);

        // 🔥 STORE IMAGE
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('top-menus', 'public');
            $data['image'] = '/storage/' . $path;
        }

        $topMenu = TopMenu::create($data);

        return response()->json(['top_menu' => $topMenu], 201);
    }

    // SHOW ONE
    public function show(TopMenu $topMenu)
    {
        return response()->json(['top_menu' => $topMenu]);
    }

    // UPDATE
    public function update(Request $request, TopMenu $topMenu)
    {
        $data = $request->validate([
            'image'       => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
            'title'       => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'sometimes|numeric|min:0',
            'category'    => 'sometimes|string|max:100',
            'is_active'   => 'boolean',
        ]);

        // 🔥 UPDATE IMAGE
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('top-menus', 'public');
            $data['image'] = '/storage/' . $path;
        }

        $topMenu->update($data);

        return response()->json(['top_menu' => $topMenu]);
    }

    // DELETE
    public function destroy(TopMenu $topMenu)
    {
        $topMenu->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}