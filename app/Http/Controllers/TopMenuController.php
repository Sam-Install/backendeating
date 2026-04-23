<?php

namespace App\Http\Controllers;

use App\Models\TopMenu;
use Illuminate\Http\Request;

class TopMenuController extends Controller
{
    public function index()
    {
        return response()->json([
            'top_menus' => TopMenu::where('is_active', true)->latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'image'       => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category'    => 'required|string|max:100',
            'is_active'   => 'nullable|in:0,1',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('top-menus', 'public');
            $data['image'] = '/storage/' . $path;
        }

        if (isset($data['is_active'])) {
            $data['is_active'] = (bool) $data['is_active'];
        }

        $topMenu = TopMenu::create($data);
        return response()->json(['top_menu' => $topMenu], 201);
    }

    public function show(TopMenu $topMenu)
    {
        return response()->json(['top_menu' => $topMenu]);
    }

    public function update(Request $request, TopMenu $topMenu)
    {
        $data = $request->validate([
            'image'       => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
            'title'       => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'sometimes|numeric|min:0',
            'category'    => 'sometimes|string|max:100',
            'is_active'   => 'nullable|in:0,1',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('top-menus', 'public');
            $data['image'] = '/storage/' . $path;
        }

        if (isset($data['is_active'])) {
            $data['is_active'] = (bool) $data['is_active'];
        }

        $topMenu->update($data);
        return response()->json(['top_menu' => $topMenu]);
    }

    public function destroy(TopMenu $topMenu)
    {
        $topMenu->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    public function adminIndex()
    {
        return response()->json([
            'top_menus' => TopMenu::latest()->get()
        ]);
    }
}