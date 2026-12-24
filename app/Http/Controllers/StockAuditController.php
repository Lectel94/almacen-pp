<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockAuditController extends Controller
{
    /**
     * Lista de productos con inconsistencias
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Filtrar por búsqueda
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Solo productos con movimientos o órdenes
        $query->where(function($q) {
            $q->whereHas('stockMovements')
              ->orWhereHas('orderDetails');
        });

        $products = $query->withCount(['stockMovements', 'orderDetails'])
            ->orderBy('name')
            ->paginate(20);

        // Agregar estado de auditoría a cada producto
        foreach ($products as $product) {
            $audit = $product->simpleStockAudit();
            $product->audit_status = $audit['summary']['is_consistent'] ? 'ok' : 'error';
            $product->issue_count = $audit['summary']['inconsistency_count'];
        }

        return view('admin.stock-audit.index', compact('products'));
    }

    /**
     * Ver detalles de auditoría de un producto
     */
    public function show(Product $product)
    {
        $audit = $product->simpleStockAudit();

        return view('admin.stock-audit.show', [
            'product' => $product,
            'audit' => $audit
        ]);
    }

    /**
     * Corregir inconsistencias de un producto
     */
    public function fix(Product $product)
    {
        $result = $product->fixSimpleInconsistencies();

        if ($result['success']) {
            return redirect()->route('admin.simple-audit.show', $product)
                ->with('success', $result['message'])
                ->with('corrections', $result['corrections'] ?? []);
        }

        return redirect()->route('admin.simple-audit.show', $product)
            ->with('error', $result['message']);
    }

    /**
     * Auditoría rápida del sistema
     */
    public function quickAudit()
    {
        $productsWithIssues = Product::whereHas('stockMovements')
            ->orWhereHas('orderDetails')
            ->get()
            ->filter(function($product) {
                return $product->hasCriticalInconsistencies();
            });

        return response()->json([
            'total_checked' => Product::count(),
            'products_with_issues' => $productsWithIssues->count(),
            'issues' => $productsWithIssues->map(function($product) {
                $audit = $product->simpleStockAudit();
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'issues' => $audit['inconsistencies']
                ];
            })
        ]);
    }
}
