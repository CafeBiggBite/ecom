<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()?->id ?? null;
        
        $orders = Order::when($userId, fn($q) => $q->where('user_id', $userId))
            ->with(['restaurant', 'orderItems.menuItem'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($orders);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.special_instructions' => 'nullable|string',
            'items.*.customizations' => 'nullable|array',
            'delivery_address' => 'required|string',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string',
            'payment_method' => 'required|in:cash_on_delivery,card,mobile_banking',
            'special_instructions' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $restaurant = \App\Models\Restaurant::findOrFail($validated['restaurant_id']);
            
            // Calculate totals
            $subtotal = 0;
            $orderItemsData = [];
            
            foreach ($validated['items'] as $item) {
                $menuItem = \App\Models\MenuItem::findOrFail($item['menu_item_id']);
                $itemTotal = $menuItem->price * $item['quantity'];
                $subtotal += $itemTotal;
                
                $orderItemsData[] = [
                    'menu_item_id' => $item['menu_item_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $menuItem->price,
                    'total_price' => $itemTotal,
                    'special_instructions' => $item['special_instructions'] ?? null,
                    'customizations' => json_encode($item['customizations'] ?? null),
                ];
            }
            
            $tax = $subtotal * 0.05; // 5% tax
            $deliveryFee = $restaurant->delivery_fee;
            $total = $subtotal + $tax + $deliveryFee;
            
            // Create order
            $order = Order::create([
                'order_number' => 'GG-' . strtoupper(Str::random(8)),
                'user_id' => $request->user()?->id,
                'restaurant_id' => $validated['restaurant_id'],
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'tax' => $tax,
                'total' => $total,
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'unpaid',
                'delivery_address' => $validated['delivery_address'],
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'special_instructions' => $validated['special_instructions'] ?? null,
            ]);
            
            // Create order items
            foreach ($orderItemsData as $itemData) {
                $order->orderItems()->create($itemData);
            }
            
            DB::commit();
            
            $order->load(['restaurant', 'orderItems.menuItem']);
            
            return response()->json($order, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create order: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $order = Order::with(['restaurant', 'orderItems.menuItem'])->findOrFail($id);

        return response()->json($order);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => 'sometimes|required|in:pending,confirmed,preparing,on_the_way,delivered,cancelled',
            'payment_status' => 'sometimes|required|in:unpaid,paid,refunded',
        ]);

        if (isset($validated['status'])) {
            $order->status = $validated['status'];
            
            // Set timestamps based on status
            switch ($validated['status']) {
                case 'confirmed':
                    $order->confirmed_at = now();
                    break;
                case 'preparing':
                    $order->prepared_at = now();
                    break;
                case 'on_the_way':
                    $order->on_the_way_at = now();
                    break;
                case 'delivered':
                    $order->delivered_at = now();
                    $order->payment_status = 'paid';
                    break;
            }
        }
        
        if (isset($validated['payment_status'])) {
            $order->payment_status = $validated['payment_status'];
        }
        
        $order->save();

        return response()->json($order);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $order = Order::findOrFail($id);
        
        // Only allow cancellation of pending orders
        if ($order->status !== 'pending') {
            return response()->json(['error' => 'Only pending orders can be cancelled'], 400);
        }
        
        $order->status = 'cancelled';
        $order->save();

        return response()->json(null, 204);
    }
}
