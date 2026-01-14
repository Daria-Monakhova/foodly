<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{

   public function index()
{
    return Recipe::all();
}
    public function create()
    {
        //
    }

    public function store(Request $request)
    {
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'instructions' => 'nullable|string',
        'cook_time' => 'required|numeric|min:1',
        'servings'=> 'required|numeric|min:1',
        'image_url'=>'nullable|url|max:500',
        'category_id'=> 'nullable|numeric'
    ]);
    
    $product = Recipe::create($validated);
    return response()->json($product, 201);
}
    }

    /**
     * Display the specified resource.
     */
  public function show($id)
{
    // Находим товар по ID или возвращаем ошибку 404
    $product = Recipe::findOrFail($id);
    return response()->json($product);
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recipe $recipe)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
            
    $product = Recipe::findOrFail($id);
    
    // Валидация данных
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'instructions' => 'nullable|string',
        'cook_time' => 'required|numeric|min:1',
        'servings'=> 'required|numeric|min:1',
        'image_url'=>'nullable|url|max:500',
        'category_id'=> 'nullable|numeric'
    ]);
    
 
    $product->update($validated);
    
    return response()->json($product);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

    $product = Recipe::findOrFail($id);
    $product->delete();

    return response()->json(null, 204);

    }
}
