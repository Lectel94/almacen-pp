<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AuditStockOrders extends Command
{
    protected $signature = 'audit:stock-orders 
                            {--product= : ID del producto específico}
                            {--order= : ID de la orden específica}
                            {--fix : Intentar corregir inconsistencias}
                            {--export : Exportar resultados a CSV}';
    
    protected $description = 'Audita la consistencia entre movimientos de stock y órdenes';
    
    public function handle()
    {
        $this->info('Iniciando auditoría de stock y órdenes...');
        
        if ($this->option('product')) {
            $this->auditSingleProduct($this->option('product'));
        } elseif ($this->option('order')) {
            $this->auditSingleOrder($this->option('order'));
        } else {
            $this->auditAllProducts();
        }
        
        $this->info('Auditoría completada.');
    }
    
    private function auditSingleProduct($productId)
    {
        $product = Product::find($productId);
        
        if (!$product) {
            $this->error("Producto con ID {$productId} no encontrado");
            return;
        }
        
        $this->info("Auditando producto: {$product->name} (ID: {$product->id})");
        
        // Verificar consistencia de movimientos
        $stockResult = $product->verifyStockMovements();
        $this->displayStockResults($stockResult);
        
        // Verificar consistencia con órdenes
        $orderResult = $product->verifyOrderConsistency();
        $this->displayOrderResults($orderResult);
        
        if ($this->option('fix')) {
            $this->attemptFix($product, $stockResult, $orderResult);
        }
    }
    
    private function auditSingleOrder($orderId)
    {
        $order = Order::with('orderDetails.product')->find($orderId);
        
        if (!$order) {
            $this->error("Orden con ID {$orderId} no encontrada");
            return;
        }
        
        $this->info("Auditando orden: #{$order->number} (ID: {$order->id})");
        
        $result = $order->verifyStockMovements();
        
        $this->table(
            ['Tipo', 'Detalle'],
            [
                ['Orden ID', $result['order_id']],
                ['Número', $result['order_number']],
                ['Válida', $result['valid'] ? '✅ Sí' : '❌ No'],
                ['Total detalles', $result['total_details']],
                ['Inconsistencias', $result['inconsistency_count']]
            ]
        );
        
        if (!empty($result['inconsistencies'])) {
            $this->warn('Inconsistencias encontradas:');
            $this->table(
                ['Tipo', 'Producto', 'Cantidad', 'Detalle'],
                array_map(function($inc) {
                    return [
                        $inc['type'],
                        $inc['product_name'] ?? 'N/A',
                        $inc['quantity'] ?? 'N/A',
                        json_encode($inc)
                    ];
                }, $result['inconsistencies'])
            );
        }
    }
    
    private function auditAllProducts()
    {
        $totalProducts = Product::count();
        $bar = $this->output->createProgressBar($totalProducts);
        
        $results = [];
        
        Product::chunk(100, function($products) use (&$results, $bar) {
            foreach ($products as $product) {
                $stockResult = $product->verifyStockMovements();
                $orderResult = $product->verifyOrderConsistency();
                
                if (!$stockResult['valid'] || !$orderResult['valid']) {
                    $results[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'sku' => $product->sku,
                        'current_stock' => $product->stock,
                        'stock_valid' => $stockResult['valid'] ? '✅' : '❌',
                        'orders_valid' => $orderResult['valid'] ? '✅' : '❌',
                        'stock_inconsistencies' => $stockResult['inconsistency_count'],
                        'order_inconsistencies' => $orderResult['inconsistency_count'],
                        'total_movements' => $stockResult['total_movements'] ?? 0
                    ];
                }
                
                $bar->advance();
            }
        });
        
        $bar->finish();
        $this->newLine();
        
        if (empty($results)) {
            $this->info('✅ Todos los productos tienen stock y órdenes consistentes.');
        } else {
            $this->warn("❌ Se encontraron " . count($results) . " productos con inconsistencias:");
            
            $this->table(
                ['ID', 'Producto', 'SKU', 'Stock', 'Mov Válido', 'Ord Válido', 'Inc Stock', 'Inc Orden', 'Total Mov'],
                $results
            );
            
            if ($this->option('export')) {
                $this->exportToCSV($results);
            }
        }
    }
    
    private function displayStockResults($result)
    {
        // ... implementar visualización de resultados
    }
    
    private function displayOrderResults($result)
    {
        // ... implementar visualización de resultados
    }
    
    private function attemptFix($product, $stockResult, $orderResult)
    {
        // Implementar lógica de corrección automática
    }
    
    private function exportToCSV($data)
    {
        $filename = 'stock_audit_' . date('Y-m-d_H-i-s') . '.csv';
        $path = storage_path('app/audits/' . $filename);
        
        // Crear directorio si no existe
        if (!file_exists(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }
        
        $handle = fopen($path, 'w');
        
        // Encabezados
        fputcsv($handle, array_keys($data[0]));
        
        // Datos
        foreach ($data as $row) {
            fputcsv($handle, $row);
        }
        
        fclose($handle);
        
        $this->info("Resultados exportados a: {$path}");
    }
}