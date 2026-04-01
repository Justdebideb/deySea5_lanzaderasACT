<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Public API — no authentication required.
 */
class ProductApiController extends Controller
{
    /**
     * GET /api/products
     * Returns paginated list of all products with supplier & inventory.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $products = Product::with(['supplier:id,name,email', 'inventory'])
                ->when($request->category, fn ($q, $cat) => $q->where('category', $cat))
                ->when($request->search,   fn ($q, $s)   => $q->where('name', 'like', "%$s%"))
                ->orderBy('name')
                ->paginate($request->get('per_page', 15));

            return response()->json([
                'status' => 'success',
                'data'   => $products,
                'meta'   => [
                    'total'        => $products->total(),
                    'per_page'     => $products->perPage(),
                    'current_page' => $products->currentPage(),
                    'last_page'    => $products->lastPage(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to retrieve products',
                'error'   => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * GET /api/products/{id}
     * Returns a single product with full supplier & inventory details.
     */
    public function show(Product $product): JsonResponse
    {
        try {
            $product->load(['supplier', 'inventory']);

            return response()->json([
                'status' => 'success',
                'data'   => $product,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to retrieve product',
                'error'   => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * GET /api/suppliers
     * Returns all active suppliers.
     */
    public function suppliers(): JsonResponse
    {
        try {
            $suppliers = Supplier::active()
                ->withCount('products')
                ->get();

            return response()->json([
                'status' => 'success',
                'data'   => $suppliers,
                'meta'   => [
                    'total' => $suppliers->count(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to retrieve suppliers',
                'error'   => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * GET /api/categories
     * Returns all available product categories.
     */
    public function categories(): JsonResponse
    {
        try {
            $categories = Product::distinct('category')
                ->orderBy('category')
                ->pluck('category')
                ->filter();

            return response()->json([
                'status' => 'success',
                'data'   => $categories,
                'meta'   => [
                    'total' => $categories->count(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Failed to retrieve categories',
                'error'   => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
