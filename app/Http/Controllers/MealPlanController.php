<?php

namespace App\Http\Controllers;

use App\Models\MealPlan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\Recipe; 
use App\Models\User;   

class MealPlanController extends Controller
{
    public function index()
    {
        try {
            $mealPlans = MealPlan::with(['recipe', 'user'])->get();
            return response()->json($mealPlans);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch meal plans',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'date' => 'required|date',
                'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
                'meal_type' => 'required|in:breakfast,lunch,dinner,snack',
                'recipe_id' => 'required|exists:recipes,id',
                'user_id' => 'required|exists:users,id'
            ]);

            $mealPlan = MealPlan::create($validated);
            
            return response()->json([
                'message' => 'Meal plan created successfully',
                'data' => $mealPlan->load(['recipe', 'user'])
            ], Response::HTTP_CREATED);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to create meal plan',
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $mealPlan = MealPlan::with(['recipe', 'user'])->findOrFail($id);
            return response()->json($mealPlan);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Meal plan not found'
            ], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $mealPlan = MealPlan::findOrFail($id);
            $validated = $request->validate([
                'date' => 'sometimes|date',
                'day_of_week' => 'sometimes|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
                'meal_type' => 'sometimes|in:breakfast,lunch,dinner,snack',
                'recipe_id' => 'sometimes|exists:recipes,id',
                'user_id' => 'sometimes|exists:users,id'
            ]);

            $mealPlan->update($validated);
            
            return response()->json([
                'message' => 'Meal plan updated successfully',
                'data' => $mealPlan->load(['recipe', 'user'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to update meal plan'
            ], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $mealPlan = MealPlan::findOrFail($id);
            $mealPlan->delete();
            
            return response()->json([
                'message' => 'Meal plan deleted successfully'
            ], Response::HTTP_NO_CONTENT);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to delete meal plan'
            ], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Дополнительные методы
     */
    public function byUser($userId)
    {
        try {
            $mealPlans = MealPlan::with('recipe')
                ->where('user_id', $userId)
                ->orderBy('date', 'desc')
                ->get();
                
            return response()->json($mealPlans);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch user meal plans'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function byDate($date)
    {
        try {
            $mealPlans = MealPlan::with(['recipe', 'user'])
                ->where('date', $date)
                ->get();
                
            return response()->json($mealPlans);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch meal plans by date'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function weekly($userId, $startDate)
    {
        try {
            $mealPlans = MealPlan::with('recipe')
                ->where('user_id', $userId)
                ->where('date', '>=', $startDate)
                ->where('date', '<=', date('Y-m-d', strtotime($startDate . ' +6 days')))
                ->orderBy('date')
                ->orderBy('meal_type')
                ->get();
                
            return response()->json($mealPlans);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch weekly meal plans'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}