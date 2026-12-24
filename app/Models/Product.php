<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Product extends Model
{

    use Auditable;

    protected $auditInclude = [
        'name',
        'description',
        'image_url',
        'sku',
        'barcode',
        'stock',
        'min_stock',
        'list_price',
        'cost_unit',
        'total_value',
        'potencial_revenue',
        'potencial_profit',
        'profit_margin',
        'markup',
        'warehouse_id',
        'category_id',
        'variant_id',
        'vendor_id',
        'active',
    ];
    protected $fillable = [
        'name',
        'description',
        'image_url',
        'sku',
        'barcode',
        'stock',
        'min_stock',
        'list_price',
        'cost_unit',
        'total_value',
        'potencial_revenue',
        'potencial_profit',
        'profit_margin',
        'markup',
        'warehouse_id',
        'category_id',
        'variant_id',
        'vendor_id',
        'active',

    ];


        /**
     * Valores por defecto para nuevos productos.
     * Normaliza NULL → 0 en campos numéricos críticos.
     */
    protected $attributes = [
        'stock'              => 0,
        'min_stock'          => 10,
        'cost_unit'          => 0,
        'list_price'         => 0,
        'total_value'        => 0,
        'potencial_revenue'  => 0,
        'potencial_profit'   => 0,
        'profit_margin'      => 15,   // margen por defecto (15%)
        'markup'             => 0,
        'active'             => 0,
    ];

    /* public function getPrecioPorRolAttribute()
    {
        $user = auth()->user();

        $precio = $this->list_price;

        if (!$user) {
            return $precio;
        }

        // Obtener el primer rol del usuario
        $role = $user->roles->first();

        // Si no tiene rol o no tiene el campo porciento, devuelve precio base
        if (!$role || !isset($role->porciento)) {
            return $precio;
        }

        $porciento = floatval($role->porciento);

        // Validar que porciento esté en rango 0 - 1
        if ($porciento <= 0 || $porciento > 1) {
            return $precio;
        }

        // Calcular precio en función del porciento del rol
        return $precio / $porciento;
    } */



    public function getPrecioPorRolAttribute()
    {
        $user = auth()->user();
        $precio = $this->list_price;

        if (!$user) {
            return $precio;
        }

        // Obtener el primer rol del usuario
        $role = $user->roles->first();

        // Si no tiene rol o no tiene el campo porciento, devuelve precio base
        if (!$role || !isset($role->porciento)) {
            return $precio;
        }

        $porciento = floatval($role->porciento);

        // Validar que porciento esté en rango 0 - 1
        if ($porciento <= 0 || $porciento > 1) {
            return $precio;
        }

        // Calcular precio en función del porciento del rol
        $precioConRol = $precio / $porciento;

        // ✅ NUEVO: Aplicar ofertas automáticamente al precio por rol
        return $this->applyOffersToPrice($precioConRol);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variant()
    {
        return $this->belongsTo(Variant::class);
    }


    public function precioParaUsuario(User $user)
    {
        $role = $user->roles->first();
        $precioBase = $this->list_price;
        if (!$role || !isset($role->porciento)) {
            return $precioBase;
        }
        $porciento = floatval($role->porciento);
        if ($porciento <= 0 || $porciento > 1) {
            return $precioBase;
        }
        $precioConRol= $precioBase / $porciento;
        return $this->applyOffersToPrice($precioConRol);
    }


    public function precioParaUsuarioSinOferta(User $user)
    {
        $role = $user->roles->first();
        $precioBase = $this->list_price;
        if (!$role || !isset($role->porciento)) {
            return $precioBase;
        }
        $porciento = floatval($role->porciento);
        if ($porciento <= 0 || $porciento > 1) {
            return $precioBase;
        }
        return $precioBase / $porciento;
    }

     public function stockMovements()
    {
        return $this->hasMany(ProductStockMovements::class);
    }

// En Product.php - Método mejorado
public function getHistoryWithOrderStatus()
{
    return $this->stockMovements()
        ->orderBy('id', 'desc')
        ->get()
        ->map(function ($movement) {
            $data = $movement->toArray();

            // Datos básicos
            $data['has_order'] = false;
            $data['order_number'] = null;
            $data['status_name'] = null;
            $data['status_color'] = null;
            $data['is_completed'] = false;
            $data['is_cancelled'] = false;
            $data['is_pending'] = false;

            // Buscar número de orden en la descripción con múltiples formatos
            $orderNumber = $this->extractOrderNumber($movement->description);

            if ($orderNumber) {
                $order = Order::with('status')->where('number', $orderNumber)->first();

                if ($order && $order->status) {
                    $data['has_order'] = true;
                    $data['order_number'] = $orderNumber;
                    $data['status_name'] = $order->status->description;
                    $data['status_color'] = $order->status->color;

                    // Flags según el nombre del estado
                    $statusName = strtolower($order->status->description);
                    $data['is_completed'] = in_array($statusName, ['completado', 'completed', 'entregado', 'finalizado', 'entregada']);
                    $data['is_cancelled'] = in_array($statusName, ['cancelado', 'cancelled', 'rechazado', 'anulado']);
                    $data['is_pending'] = in_array($statusName, ['pendiente', 'pending', 'procesando', 'processing', 'en_proceso']);
                }
            }

            return $data;
        });
}

/**
 * Extrae el número de orden de la descripción del movimiento
 * Soporta múltiples formatos:
 * - Orden: LFD-133
 * - Orden : LFD-133
 * - Orden LFD-133
 * - Order: LFD-133
 * - N° Orden: LFD-133
 * - #Orden: LFD-133
 */
private function extractOrderNumber($description)
{
    // Patrones posibles para encontrar el número de orden
    $patterns = [
        '/Orden\s*:\s*([A-Z0-9\-]+)/i',           // Orden: LFD-133 o Orden : LFD-133
        '/Orden\s+([A-Z0-9\-]+)/i',                // Orden LFD-133
        '/Order\s*:\s*([A-Z0-9\-]+)/i',            // Order: LFD-133
        '/N°\s*Orden\s*:\s*([A-Z0-9\-]+)/i',       // N° Orden: LFD-133
        '/#Orden\s*:\s*([A-Z0-9\-]+)/i',           // #Orden: LFD-133
        '/Orden\s*N°\s*([A-Z0-9\-]+)/i',           // Orden N° LFD-133
        '/Orden\s*#\s*([A-Z0-9\-]+)/i',            // Orden # LFD-133
    ];

    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $description, $matches)) {
            return $matches[1];
        }
    }

    return null;
}

     public function reviews()
    {
        return $this->hasMany(Reviews::class);
    }

    /**
     * Actualiza el stock del producto y registra el movimiento
     *
     * @param int $quantity La cantidad del movimiento
     * @param string $type El tipo de movimiento ('entrada', 'salida', 'ajuste', 'devolucion')
     * @param string|null $description Opcional, descripción del movimiento
     * @return void
     */
    public function updateStock($quantity, $type, $description = null)
    {

        // Registrar stock actual antes de modificar
            $currentStock = $this->stock;

        // Actualizar stock
        if ($type === 'entrada' || $type === 'devolucion') {
            $this->stock += $quantity;
        } elseif ($type === 'salida') {
            $this->stock -= $quantity;
        }   elseif($type === 'ajuste'){
            $this->stock = $quantity;
        }

        $this->save();

        // Registrar movimiento
        $this->stockMovements()->create([
            'movement_type' => $type,
            'quantity' => $quantity,
            'description' => $description,
            'stock_actual' => $currentStock, // Guardar el stock justo antes del movimiento
            'stock_despues' => $this->stock, // Guardar el stock justo despues del movimiento
        ]);
    }


    public function StartHistoryStock()
    {

        // Registrar movimiento
        $this->stockMovements()->create([
            'movement_type' => 'ajuste',
            'quantity' => 0,
            'description' => 'Inicio de Historial.',
            'stock_actual' => $this->stock, // Guardar el stock justo antes del movimiento
            'stock_despues' => $this->stock, // Guardar el stock justo despues del movimiento
        ]);
    }

    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class);
    }


    /**
     * Aplica ofertas activas a un precio dado
     */
    private function applyOffersToPrice($basePrice)
    {
        // Buscar ofertas activas para este producto específico
        $productOffers = Offer::whereHas('offerApplicables', function($query) {
            $query->where('product_id', $this->id);
        })->where('is_active', true)
        ->where('start_date', '<=', now())
        ->where('end_date', '>=', now())
        ->get();

        // Buscar ofertas por categoría
        $categoryOffers = Offer::whereHas('offerApplicables', function($query) {
            $query->where('category_id', $this->category_id);
        })->where('is_active', true)
        ->where('start_date', '<=', now())
        ->where('end_date', '>=', now())
        ->get();

        // ✅ NUEVO: Buscar ofertas que aplican a todos los productos
        $globalOffers = Offer::whereHas('offerApplicables', function($query) {
            $query->whereNull('product_id')
                ->whereNull('category_id');
        })->where('is_active', true)
        ->where('start_date', '<=', now())
        ->where('end_date', '>=', now())
        ->get();

        $allOffers = $productOffers->merge($categoryOffers)->merge($globalOffers);

        if ($allOffers->isEmpty()) {
            return $basePrice;
        }

        // Aplicar la oferta con mayor descuento
        $bestPrice = $basePrice;
        foreach ($allOffers as $offer) {
            $discountedPrice = $offer->getDiscountedPrice($basePrice);
            if ($discountedPrice < $bestPrice) {
                $bestPrice = $discountedPrice;
            }
        }

        return $bestPrice;
    }

    /**
     * Mantener el método original para casos específicos
     */
    public function getPriceWithoutOffersAttribute()
    {
        $user = auth()->user();
        $precio = $this->list_price;

        if (!$user) {
            return $precio;
        }

        $role = $user->roles->first();

        if (!$role || !isset($role->porciento)) {
            return $precio;
        }

        $porciento = floatval($role->porciento);

        if ($porciento <= 0 || $porciento > 1) {
            return $precio;
        }

        return $precio / $porciento;
    }

    /**
     * Actualizar el has_offer para que use el precio sin ofertas
     */
    public function getHasOfferAttribute()
    {
        $precioSinOfertas = $this->price_without_offers;
        $precioConOfertas = $this->precio_por_rol;

        return $precioConOfertas < $precioSinOfertas;
    }








    // En Product.php, agrega estos métodos

    /**
     * Auditoría simple: Verifica consistencia básica entre movimientos y órdenes
     */
    public function simpleStockAudit()
    {
        $inconsistencies = [];
        $summary = [
            'product_id' => $this->id,
            'product_name' => $this->name,
            'stock_actual' => $this->stock,
            'total_movements' => $this->stockMovements()->count(),
            'total_orders' => $this->orderDetails()->count(),
            'is_consistent' => true,
            'inconsistency_count' => 0
        ];

        // 1. Verificar movimientos de salida vs órdenes
        $saleMovements = $this->stockMovements()
            ->where('movement_type', 'salida')
            ->where('description', 'like', '%Orden:%')
            ->get();

        foreach ($saleMovements as $movement) {
            // Extraer número de orden de la descripción
            if (preg_match('/Orden:\s*([A-Z0-9\-]+)/i', $movement->description, $matches)) {
                $orderNumber = $matches[1];
                $order = Order::where('number', $orderNumber)->first();

                if (!$order) {
                    $inconsistencies[] = [
                        'type' => 'orden_no_existe',
                        'message' => "Orden #{$orderNumber} no existe en el sistema",
                        'movement_id' => $movement->id,
                        'movement_date' => $movement->created_at->format('Y-m-d H:i'),
                        'quantity' => $movement->quantity
                    ];
                } else {
                    // Verificar si el producto está en la orden
                    $orderDetail = $order->orderDetails()
                        ->where('product_id', $this->id)
                        ->first();

                    if (!$orderDetail) {
                        $inconsistencies[] = [
                            'type' => 'producto_falta_en_orden',
                            'message' => "Producto no aparece en la orden #{$orderNumber}",
                            'movement_id' => $movement->id,
                            'order_id' => $order->id,
                            'order_number' => $orderNumber,
                            'quantity' => $movement->quantity
                        ];
                    } elseif ($orderDetail->quantity != $movement->quantity) {
                        $inconsistencies[] = [
                            'type' => 'cantidad_no_coincide',
                            'message' => "Cantidad en movimiento ({$movement->quantity}) no coincide con orden ({$orderDetail->quantity})",
                            'movement_id' => $movement->id,
                            'order_id' => $order->id,
                            'order_number' => $orderNumber,
                            'movement_quantity' => $movement->quantity,
                            'order_quantity' => $orderDetail->quantity
                        ];
                    }
                }
            }
        }

        // 2. Verificar órdenes vs movimientos (reverso)
        $orderDetails = $this->orderDetails()->with('order')->get();

        foreach ($orderDetails as $detail) {
            $order = $detail->order;

            // Buscar movimiento correspondiente
            $movement = $this->stockMovements()
                ->where('movement_type', 'salida')
                ->where('description', 'like', '%Orden:' . $order->number . '%')
                ->first();

            if (!$movement) {
                $inconsistencies[] = [
                    'type' => 'movimiento_faltante',
                    'message' => "Falta movimiento de stock para la orden #{$order->number}",
                    'order_id' => $order->id,
                    'order_number' => $order->number,
                    'order_date' => $order->created_at->format('Y-m-d H:i'),
                    'quantity' => $detail->quantity
                ];
            }
        }

        // 3. Verificar consistencia de stock (opcional simple)
        $totalEntradas = $this->stockMovements()
            ->whereIn('movement_type', ['entrada', 'devolucion'])
            ->sum('quantity');

        $totalSalidas = $this->stockMovements()
            ->where('movement_type', 'salida')
            ->sum('quantity');

        $stockCalculado = $totalEntradas - $totalSalidas;

        if ($stockCalculado != $this->stock) {
            $inconsistencies[] = [
                'type' => 'stock_inconsistente',
                'message' => "Stock calculado ({$stockCalculado}) no coincide con stock actual ({$this->stock})",
                'stock_calculado' => $stockCalculado,
                'stock_actual' => $this->stock,
                'diferencia' => $this->stock - $stockCalculado
            ];
        }

        $summary['inconsistency_count'] = count($inconsistencies);
        $summary['is_consistent'] = empty($inconsistencies);

        return [
            'summary' => $summary,
            'inconsistencies' => $inconsistencies,
            'stats' => [
                'total_entradas' => $totalEntradas,
                'total_salidas' => $totalSalidas,
                'stock_calculado' => $stockCalculado
            ]
        ];
    }

    /**
     * Corregir inconsistencias básicas
     */
    public function fixSimpleInconsistencies()
    {
        DB::beginTransaction();

        try {
            $corrections = [];
            $audit = $this->simpleStockAudit();

            foreach ($audit['inconsistencies'] as $issue) {
                switch ($issue['type']) {
                    case 'movimiento_faltante':
                        // Crear movimiento faltante
                        $this->stockMovements()->create([
                            'movement_type' => 'salida',
                            'quantity' => $issue['quantity'],
                            'description' => 'Ajuste automático: Orden #' . $issue['order_number'],
                            'stock_actual' => $this->stock,
                            'stock_despues' => $this->stock - $issue['quantity']
                        ]);

                        $this->stock -= $issue['quantity'];
                        $this->save();

                        $corrections[] = [
                            'type' => 'movimiento_creado',
                            'order' => $issue['order_number'],
                            'quantity' => $issue['quantity']
                        ];
                        break;

                    case 'stock_inconsistente':
                        // Ajustar stock
                        $oldStock = $this->stock;
                        $this->stock = $issue['stock_calculado'];
                        $this->save();

                        $this->stockMovements()->create([
                            'movement_type' => 'ajuste',
                            'quantity' => 0,
                            'description' => "Ajuste automático. Stock anterior: {$oldStock}, Nuevo: {$this->stock}",
                            'stock_actual' => $oldStock,
                            'stock_despues' => $this->stock
                        ]);

                        $corrections[] = [
                            'type' => 'stock_ajustado',
                            'old_stock' => $oldStock,
                            'new_stock' => $this->stock
                        ];
                        break;
                }
            }

            DB::commit();

            return [
                'success' => true,
                'message' => 'Correcciones aplicadas: ' . count($corrections),
                'corrections' => $corrections
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Método rápido para verificar solo inconsistencias críticas
     */
    public function hasCriticalInconsistencies()
    {
        $audit = $this->simpleStockAudit();
        return !$audit['summary']['is_consistent'];
    }


}
