<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Return summary stats for the dashboard.
     * All roles with access to the dashboard can call this.
     */
    public function stats(Request $request): JsonResponse
    {
        $totalProducts  = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $totalUsers     = User::count();
        $activeUsers    = User::where('is_active', true)->count();

        // Low-stock: products whose inventory quantity ≤ their reorder_level
        // (Using a subquery since Inventory table holds quantity per location)
        $lowStock = Product::whereHas('inventory', function ($q) {
            $q->whereColumn('quantity', '<=', 'products.reorder_level')
              ->where('quantity', '>', 0);
        })->orWhere(function ($q) {
            $q->where('reorder_level', '>', 0)
              ->whereDoesntHave('inventory');
        })->count();

        return response()->json([
            'stats' => [
                'total_products'  => $totalProducts,
                'active_products' => $activeProducts,
                'total_users'     => $totalUsers,
                'active_users'    => $activeUsers,
                'low_stock'       => $lowStock,
            ],
        ]);
    }
}
