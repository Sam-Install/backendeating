<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FoodController extends Controller
{
    /**
     * Display a listing of the resource (PUBLIC - for frontend).
     */
    public function index()
    {
        $foods = Food::where('is_active', true)
                     ->orderBy('created_at', 'desc')
                     ->get();
        
        return response()->json(['foods' => $foods]);
    }

    /**
     * Display a listing for admin (includes inactive items).
     */
    public function adminIndex()
    {
        $foods = Food::orderBy('created_at', 'desc')->get();
        
        return response()->json(['menus' => $foods]);
    }

    /**
     * Store a newly created resource (ADMIN).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:100',
            'is_active' => 'nullable|boolean',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('foods', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        $food = Food::create($validated);

        return response()->json([
            'message' => 'Food created successfully',
            'food' => $food
        ], 201);
    }

    /**
     * Display the specified resource (PUBLIC).
     */
    public function show(string $id)
    {
        $food = Food::findOrFail($id);
        return response()->json(['food' => $food]);
    }

    /**
     * Update the specified resource (ADMIN).
     */
    public function update(Request $request, string $id)
    {
        $food = Food::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0',
            'category' => 'sometimes|string|max:100',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($food->image && str_starts_with($food->image, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $food->image);
                Storage::disk('public')->delete($oldPath);
            }
            
            $path = $request->file('image')->store('foods', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        if ($request->has('is_active')) {
            $validated['is_active'] = $request->boolean('is_active');
        }

        $food->update($validated);

        return response()->json([
            'message' => 'Food updated successfully',
            'food' => $food
        ]);
    }

    /**
     * Remove the specified resource (ADMIN).
     */
    public function destroy(string $id)
    {
        $food = Food::findOrFail($id);
        
        // Delete image if exists
        if ($food->image && str_starts_with($food->image, '/storage/')) {
            $oldPath = str_replace('/storage/', '', $food->image);
            Storage::disk('public')->delete($oldPath);
        }
        
        $food->delete();

        return response()->json(['message' => 'Food deleted successfully']);
    }
}