<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RestaurantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $restaurants = Restaurant::where('is_active', true)
            ->with('categories')
            ->orderBy('rating', 'desc')
            ->paginate(20);

        return response()->json($restaurants);
    }

    /**
     * Search restaurants by name, cuisine, or location.
     */
    public function search(Request $request): JsonResponse
    {
        $query = Restaurant::where('is_active', true);
        
        if ($request->has('q')) {
            $searchTerm = $request->input('q');
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('city', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        if ($request->has('city')) {
            $query->where('city', $request->input('city'));
        }
        
        if ($request->has('min_rating')) {
            $query->where('rating', '>=', $request->input('min_rating'));
        }
        
        if ($request->has('max_delivery_fee')) {
            $query->where('delivery_fee', '<=', $request->input('max_delivery_fee'));
        }
        
        $restaurants = $query->with('categories')
            ->orderBy('rating', 'desc')
            ->paginate(20);

        return response()->json($restaurants);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'image_url' => 'nullable|url',
            'banner_image_url' => 'nullable|url',
            'delivery_fee' => 'nullable|numeric|min:0',
            'min_order' => 'nullable|integer|min:0',
            'estimated_delivery_time' => 'nullable|integer|min:1',
            'rating' => 'nullable|numeric|min:0|max:5',
        ]);

        $restaurant = Restaurant::create($validated);

        return response()->json($restaurant, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $restaurant = Restaurant::with(['categories.menuItems'])->findOrFail($id);

        return response()->json($restaurant);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $restaurant = Restaurant::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'sometimes|required|string',
            'city' => 'sometimes|required|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'image_url' => 'nullable|url',
            'banner_image_url' => 'nullable|url',
            'delivery_fee' => 'nullable|numeric|min:0',
            'min_order' => 'nullable|integer|min:0',
            'estimated_delivery_time' => 'nullable|integer|min:1',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_active' => 'nullable|boolean',
        ]);

        $restaurant->update($validated);

        return response()->json($restaurant);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $restaurant = Restaurant::findOrFail($id);
        $restaurant->delete();

        return response()->json(null, 204);
    }
}
