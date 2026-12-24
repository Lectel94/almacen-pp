<?php
namespace App\Traits;

trait StockAuditable
{
    public function getStockAuditReport()
    {
        $report = [
            'product' => [
                'id' => $this->id,
                'name' => $this->name,
                'sku' => $this->sku,
                'current_stock' => $this->stock
            ],
            'stock_movements' => $this->verifyStockMovements(),
            'order_consistency' => $this->verifyOrderConsistency(),
            'summary' => [
                'total_movements' => $this->stockMovements()->count(),
                'total_orders' => $this->orderDetails()->distinct('order_id')->count(),
                'total_quantity_sold' => $this->orderDetails()->sum('quantity'),
                'total_quantity_moved' => $this->stockMovements()
                    ->where('movement_type', 'salida')
                    ->sum('quantity')
            ]
        ];
        
        return $report;
    }
    
    public function reconcileStock()
    {
        DB::beginTransaction();
        
        try {
            // 1. Calcular stock teórico basado en movimientos
            $movements = $this->stockMovements()->orderBy('created_at')->get();
            $theoreticalStock = $movements->first()->stock_actual ?? 0;
            
            foreach ($movements as $movement) {
                switch ($movement->movement_type) {
                    case 'entrada':
                    case 'devolucion':
                        $theoreticalStock += $movement->quantity;
                        break;
                    case 'salida':
                        $theoreticalStock -= $movement->quantity;
                        break;
                    case 'ajuste':
                        $theoreticalStock = $movement->stock_despues;
                        break;
                }
            }
            
            // 2. Si hay diferencia, crear ajuste
            if ($theoreticalStock != $this->stock) {
                $this->updateStock(
                    $theoreticalStock,
                    'ajuste',
                    'Ajuste automático por reconciliación. Stock anterior: ' . $this->stock
                );
                
                Log::info("Stock reconciliado para producto {$this->id}", [
                    'product_id' => $this->id,
                    'old_stock' => $this->stock,
                    'new_stock' => $theoreticalStock,
                    'difference' => $theoreticalStock - $this->stock
                ]);
            }
            
            DB::commit();
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error reconciliando stock producto {$this->id}: " . $e->getMessage());
            return false;
        }
    }
}

// En el modelo Product.php, agregar:
use App\Traits\StockAuditable;

class Product extends Model
{
    use StockAuditable;
    // ... resto del código
}