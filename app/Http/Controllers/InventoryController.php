<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Salon;
use App\Models\SalonOwner;
use App\Models\Supplier;
use App\Models\InventoryOrder;
use App\Models\StockReport;
use App\Models\StockMovement;
use App\Models\SystemLog;
use App\Models\ActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    /**
     * Verify salon ownership
     */
    private function verifySalonOwnership($salonId): bool
    {
        $user = Auth::user();
        $salonOwner = SalonOwner::where('id_user', $user->id_user)->first();

        if (!$salonOwner) {
            return false;
        }

        return in_array($salonId, $salonOwner->salons()->pluck('id_salon')->toArray());
    }

    /**
     * Get all products for a salon
     * GET /api/salons/{id}/inventory/products
     */
    public function getProducts($salonId): JsonResponse
    {
        try {
            if (!$this->verifySalonOwnership($salonId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $products = Inventory::where('id_salon', $salonId)
                ->with('product')
                ->get()
                ->map(function ($inventory) {
                    return [
                        'id' => $inventory->product->id_product,
                        'name' => $inventory->product->name,
                        'sku' => $inventory->product->sku,
                        'barcode' => $inventory->product->barcode ?? null,
                        'category' => $inventory->product->category,
                        'quantity' => $inventory->quantity,
                        'min_quantity' => $inventory->low_stock_threshold,
                        'unit_price' => $inventory->product->price,
                        'cost_price' => $inventory->product->cost_price,
                        'supplier_id' => null, // À ajouter si lien direct
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Products retrieved successfully',
                'data' => [
                    'total' => $products->count(),
                    'products' => $products->values(),
                ],
            ]);
        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'get_inventory_products_error',
                'table_name' => 'inventory',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving products',
                'error_code' => 'GET_PRODUCTS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create a new product
     * POST /api/salons/{id}/inventory/products
     */
    public function createProduct(Request $request, $salonId): JsonResponse
    {
        try {
            if (!$this->verifySalonOwnership($salonId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'sku' => 'required|string|unique:products',
                'category' => 'required|string',
                'unit_price' => 'required|numeric|min:0',
                'cost_price' => 'nullable|numeric|min:0',
                'quantity' => 'required|integer|min:0',
                'min_quantity' => 'required|integer|min:0',
                'brand' => 'nullable|string',
                'description' => 'nullable|string',
                'barcode' => 'nullable|string',
            ]);

            // Create product
            $product = Product::create([
                'name' => $validated['name'],
                'sku' => $validated['sku'],
                'category' => $validated['category'],
                'price' => $validated['unit_price'],
                'cost_price' => $validated['cost_price'] ?? 0,
                'brand' => $validated['brand'] ?? null,
                'description' => $validated['description'] ?? null,
                'barcode' => $validated['barcode'] ?? null,
                'is_active' => true,
            ]);

            // Create inventory record
            $inventory = Inventory::create([
                'id_product' => $product->id_product,
                'id_salon' => $salonId,
                'quantity' => $validated['quantity'],
                'low_stock_threshold' => $validated['min_quantity'],
                'reorder_quantity' => $validated['quantity'],
            ]);

            ActivityLog::create([
                'log_name' => 'inventory',
                'action' => 'create',
                'description' => 'Product created: ' . $product->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => Auth::user()->id_user,
                'subject_type' => 'App\Models\Product',
                'subject_id' => $product->id_product,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product created successfully',
                'data' => [
                    'product' => [
                        'id' => $product->id_product,
                        'name' => $product->name,
                        'sku' => $product->sku,
                        'category' => $product->category,
                        'quantity' => $inventory->quantity,
                        'min_quantity' => $inventory->low_stock_threshold,
                        'unit_price' => $product->price,
                    ],
                ],
            ], 201);
        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'create_product_error',
                'table_name' => 'products',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error creating product',
                'error_code' => 'CREATE_PRODUCT_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a product
     * PUT /api/salons/{id}/inventory/products/{productId}
     */
    public function updateProduct(Request $request, $salonId, $productId): JsonResponse
    {
        try {
            if (!$this->verifySalonOwnership($salonId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $inventory = Inventory::where('id_salon', $salonId)
                ->where('id_product', $productId)
                ->with('product')
                ->first();

            if (!$inventory) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found',
                    'error_code' => 'PRODUCT_NOT_FOUND',
                ], 404);
            }

            $validated = $request->validate([
                'name' => 'nullable|string|max:255',
                'category' => 'nullable|string',
                'unit_price' => 'nullable|numeric|min:0',
                'cost_price' => 'nullable|numeric|min:0',
                'quantity' => 'nullable|integer|min:0',
                'min_quantity' => 'nullable|integer|min:0',
                'brand' => 'nullable|string',
                'description' => 'nullable|string',
            ]);

            // Update product
            $inventory->product->update(array_filter([
                'name' => $validated['name'] ?? null,
                'category' => $validated['category'] ?? null,
                'price' => $validated['unit_price'] ?? null,
                'cost_price' => $validated['cost_price'] ?? null,
                'brand' => $validated['brand'] ?? null,
                'description' => $validated['description'] ?? null,
            ], fn($value) => $value !== null));

            // Update inventory
            if (isset($validated['quantity'])) {
                $oldQuantity = $inventory->quantity;
                $inventory->update(['quantity' => $validated['quantity']]);

                // Log stock movement
                StockMovement::create([
                    'id_inventory' => $inventory->id_inventory,
                    'id_user' => Auth::user()->id_user,
                    'movement_type' => 'adjustment',
                    'quantity_change' => $validated['quantity'] - $oldQuantity,
                    'notes' => 'Manual adjustment',
                ]);
            }

            if (isset($validated['min_quantity'])) {
                $inventory->update(['low_stock_threshold' => $validated['min_quantity']]);
            }

            ActivityLog::create([
                'log_name' => 'inventory',
                'action' => 'update',
                'description' => 'Product updated: ' . $inventory->product->name,
                'causer_type' => 'App\Models\User',
                'causer_id' => Auth::user()->id_user,
                'subject_type' => 'App\Models\Product',
                'subject_id' => $inventory->product->id_product,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully',
                'data' => [
                    'product' => [
                        'id' => $inventory->product->id_product,
                        'name' => $inventory->product->name,
                        'quantity' => $inventory->quantity,
                        'min_quantity' => $inventory->low_stock_threshold,
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'update_product_error',
                'table_name' => 'products',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error updating product',
                'error_code' => 'UPDATE_PRODUCT_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a product
     * DELETE /api/salons/{id}/inventory/products/{productId}
     */
    public function deleteProduct($salonId, $productId): JsonResponse
    {
        try {
            if (!$this->verifySalonOwnership($salonId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $inventory = Inventory::where('id_salon', $salonId)
                ->where('id_product', $productId)
                ->with('product')
                ->first();

            if (!$inventory) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found',
                    'error_code' => 'PRODUCT_NOT_FOUND',
                ], 404);
            }

            $productName = $inventory->product->name;
            $inventory->delete();
            $inventory->product->delete();

            ActivityLog::create([
                'log_name' => 'inventory',
                'action' => 'delete',
                'description' => 'Product deleted: ' . $productName,
                'causer_type' => 'App\Models\User',
                'causer_id' => Auth::user()->id_user,
                'subject_type' => 'App\Models\Product',
                'subject_id' => $productId,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully',
            ]);
        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'delete_product_error',
                'table_name' => 'products',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error deleting product',
                'error_code' => 'DELETE_PRODUCT_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get inventory stats
     * GET /api/salons/{id}/inventory/stats
     */
    public function getStats($salonId): JsonResponse
    {
        try {
            if (!$this->verifySalonOwnership($salonId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $inventory = Inventory::where('id_salon', $salonId)
                ->with('product')
                ->get();

            $totalProducts = $inventory->count();
            $lowStockProducts = $inventory->filter(fn($inv) => $inv->quantity <= $inv->low_stock_threshold)->count();
            $outOfStockProducts = $inventory->filter(fn($inv) => $inv->quantity === 0)->count();
            $totalInventoryValue = $inventory->sum(fn($inv) => $inv->quantity * $inv->product->price);

            return response()->json([
                'success' => true,
                'message' => 'Stats retrieved successfully',
                'data' => [
                    'totalProducts' => $totalProducts,
                    'lowStockProducts' => $lowStockProducts,
                    'outOfStockProducts' => $outOfStockProducts,
                    'activeAlerts' => $lowStockProducts + $outOfStockProducts,
                    'totalInventoryValue' => round($totalInventoryValue, 2),
                ],
            ]);
        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'get_inventory_stats_error',
                'table_name' => 'inventory',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving stats',
                'error_code' => 'GET_STATS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get inventory alerts
     * GET /api/salons/{id}/inventory/alerts
     */
    public function getAlerts($salonId): JsonResponse
    {
        try {
            if (!$this->verifySalonOwnership($salonId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $alerts = Inventory::where('id_salon', $salonId)
                ->with('product')
                ->where(function ($query) {
                    $query->whereRaw('quantity <= low_stock_threshold')
                        ->orWhere('quantity', 0);
                })
                ->get()
                ->map(function ($inventory) {
                    $alertType = $inventory->quantity === 0 ? 'OUT_OF_STOCK' : 'LOW_STOCK';
                    return [
                        'id' => $inventory->id_inventory,
                        'product_id' => $inventory->product->id_product,
                        'product_name' => $inventory->product->name,
                        'alert_type' => $alertType,
                        'current_quantity' => $inventory->quantity,
                        'min_quantity' => $inventory->low_stock_threshold,
                        'status' => 'active',
                        'created_at' => $inventory->created_at,
                    ];
                });

            return response()->json([
                'success' => true,
                'message' => 'Alerts retrieved successfully',
                'data' => [
                    'total' => $alerts->count(),
                    'alerts' => $alerts->values(),
                ],
            ]);
        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'get_alerts_error',
                'table_name' => 'inventory',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving alerts',
                'error_code' => 'GET_ALERTS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update alert status
     * PUT /api/salons/{id}/inventory/alerts/{alertId}
     */
    public function updateAlertStatus(Request $request, $salonId, $alertId): JsonResponse
    {
        try {
            if (!$this->verifySalonOwnership($salonId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $inventory = Inventory::where('id_salon', $salonId)
                ->where('id_inventory', $alertId)
                ->first();

            if (!$inventory) {
                return response()->json([
                    'success' => false,
                    'message' => 'Alert not found',
                    'error_code' => 'ALERT_NOT_FOUND',
                ], 404);
            }

            $validated = $request->validate([
                'status' => 'required|in:active,resolved',
            ]);

            // Status resolved is implicit when stock is above threshold
            if ($validated['status'] === 'resolved') {
                $inventory->update(['last_restocked' => now()]);
            }

            ActivityLog::create([
                'log_name' => 'inventory',
                'action' => 'update_alert',
                'description' => 'Alert status updated to: ' . $validated['status'],
                'causer_type' => 'App\Models\User',
                'causer_id' => Auth::user()->id_user,
                'subject_type' => 'App\Models\Inventory',
                'subject_id' => $inventory->id_inventory,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'status' => 'success',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Alert status updated',
                'data' => [
                    'status' => $validated['status'],
                ],
            ]);
        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'update_alert_error',
                'table_name' => 'inventory',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error updating alert',
                'error_code' => 'UPDATE_ALERT_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get consumption stats
     * GET /api/salons/{id}/inventory/consumption-stats
     */
    public function getConsumptionStats($salonId): JsonResponse
    {
        try {
            if (!$this->verifySalonOwnership($salonId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $inventory = Inventory::where('id_salon', $salonId)
                ->with(['product', 'stock_movements'])
                ->get();

            $totalStockValue = $inventory->sum(fn($inv) => $inv->quantity * $inv->product->price);
            $totalCost = $inventory->sum(fn($inv) => $inv->quantity * $inv->product->cost_price);
            $costRatio = $totalCost > 0 ? ($totalCost / $totalStockValue * 100) : 0;

            // Calculate average consumption from stock movements
            $movements = StockMovement::whereIn('id_inventory', $inventory->pluck('id_inventory'))
                ->where('movement_type', 'consumption')
                ->where('created_at', '>=', now()->subDays(30))
                ->get();

            $averageConsumption = $inventory->count() > 0 ? $movements->sum('quantity_change') / 30 : 0;

            $mostConsumed = StockMovement::whereIn('id_inventory', $inventory->pluck('id_inventory'))
                ->where('movement_type', 'consumption')
                ->groupBy('id_inventory')
                ->selectRaw('id_inventory, SUM(ABS(quantity_change)) as total_consumed')
                ->orderByDesc('total_consumed')
                ->limit(5)
                ->with('inventory.product')
                ->get()
                ->map(fn($m) => [
                    'product_id' => $m->inventory->product->id_product,
                    'product_name' => $m->inventory->product->name,
                    'consumed_units' => $m->total_consumed,
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Consumption stats retrieved successfully',
                'data' => [
                    'totalStockValue' => round($totalStockValue, 2),
                    'costRatio' => round($costRatio, 2),
                    'averageConsumption' => round($averageConsumption, 2),
                    'mostConsumedProducts' => $mostConsumed->values(),
                ],
            ]);
        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'get_consumption_stats_error',
                'table_name' => 'inventory',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving consumption stats',
                'error_code' => 'GET_CONSUMPTION_STATS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get product history
     * GET /api/salons/{id}/inventory/products/{productId}/history
     */
    public function getProductHistory($salonId, $productId): JsonResponse
    {
        try {
            if (!$this->verifySalonOwnership($salonId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $inventory = Inventory::where('id_salon', $salonId)
                ->where('id_product', $productId)
                ->with('product')
                ->first();

            if (!$inventory) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found',
                    'error_code' => 'PRODUCT_NOT_FOUND',
                ], 404);
            }

            $history = StockMovement::where('id_inventory', $inventory->id_inventory)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(fn($movement) => [
                    'id' => $movement->id_movement,
                    'movement_type' => $movement->movement_type,
                    'quantity_change' => $movement->quantity_change,
                    'notes' => $movement->notes,
                    'created_at' => $movement->created_at,
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Product history retrieved successfully',
                'data' => [
                    'product_name' => $inventory->product->name,
                    'total_movements' => $history->count(),
                    'history' => $history->values(),
                ],
            ]);
        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'get_product_history_error',
                'table_name' => 'stock_movements',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving product history',
                'error_code' => 'GET_HISTORY_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get suppliers for a salon
     * GET /api/salons/{id}/inventory/suppliers
     */
    public function getSuppliers($salonId): JsonResponse
    {
        try {
            if (!$this->verifySalonOwnership($salonId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $suppliers = Supplier::all()
                ->map(fn($supplier) => [
                    'id' => $supplier->id_supplier,
                    'name' => $supplier->name,
                    'status' => $supplier->status,
                    'contact_person' => $supplier->contact_person,
                    'email' => $supplier->email,
                    'phone' => $supplier->phone,
                    'address' => $supplier->address,
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Suppliers retrieved successfully',
                'data' => $suppliers->values(),
            ]);
        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'get_suppliers_error',
                'table_name' => 'suppliers',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving suppliers',
                'error_code' => 'GET_SUPPLIERS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get inventory orders for a salon
     * GET /api/salons/{id}/inventory/orders
     */
    public function getOrders($salonId): JsonResponse
    {
        try {
            if (!$this->verifySalonOwnership($salonId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $orders = InventoryOrder::where('id_salon', $salonId)
                ->with(['supplier', 'items'])
                ->orderBy('order_date', 'desc')
                ->paginate(20);

            $formatted = $orders->items();
            $data = array_map(function ($order) {
                return [
                    'id' => $order->id_order,
                    'supplier_id' => $order->id_supplier,
                    'supplier_name' => $order->supplier->name ?? null,
                    'order_date' => $order->order_date->format('Y-m-d'),
                    'status' => $order->status,
                    'total_amount' => $order->total_amount,
                    'items_count' => $order->items->count(),
                ];
            }, $formatted);

            return response()->json([
                'success' => true,
                'message' => 'Orders retrieved successfully',
                'data' => $data,
                'pagination' => [
                    'page' => $orders->currentPage(),
                    'limit' => $orders->perPage(),
                    'total' => $orders->total(),
                ],
            ]);
        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'get_orders_error',
                'table_name' => 'inventory_orders',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving orders',
                'error_code' => 'GET_ORDERS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get stock reports for a salon
     * GET /api/salons/{id}/inventory/stock-reports
     */
    public function getStockReports($salonId): JsonResponse
    {
        try {
            if (!$this->verifySalonOwnership($salonId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                    'error_code' => 'UNAUTHORIZED',
                ], 403);
            }

            $reports = StockReport::where('id_salon', $salonId)
                ->with(['product', 'reportedBy'])
                ->orderBy('reported_at', 'desc')
                ->get()
                ->map(fn($report) => [
                    'id' => $report->id_report,
                    'product_id' => $report->id_product,
                    'product_name' => $report->product->name ?? 'Unknown Product',
                    'reported_by' => $report->reportedBy->name ?? 'Unknown',
                    'reason' => $report->reason,
                    'status' => $report->status,
                    'reported_at' => $report->reported_at->format('Y-m-d\TH:i:s\Z'),
                    'resolved_at' => $report->resolved_at ? $report->resolved_at->format('Y-m-d\TH:i:s\Z') : null,
                    'notes' => $report->notes,
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Stock reports retrieved successfully',
                'data' => $reports->values(),
            ]);
        } catch (\Exception $e) {
            SystemLog::create([
                'id_user' => Auth::user()->id_user ?? null,
                'action_type' => 'get_stock_reports_error',
                'table_name' => 'stock_reports',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error retrieving stock reports',
                'error_code' => 'GET_REPORTS_ERROR',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
