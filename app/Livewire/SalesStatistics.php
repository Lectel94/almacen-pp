<?php
// app/Livewire/SalesStatistics.php

namespace App\Livewire;

use Livewire\Component;
use App\Models\{Order, User, OrderDetail, Product, ProductStockMovements};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class SalesStatistics extends Component
{
    public $startDate;
    public $endDate;

    /**
     * Rango de fechas activo.
     * Valores: '7d' | '30d' | 'month' | 'year' | 'all' | 'custom'
     */
    public $dateRange = '30d';

    public $customerIds = [];
    public $productIds = [];

    // Listas pre-cargadas para los filtros (id + name)
    public $customersList = [];
    public $productsList  = [];

    // PROPIEDADES PARA FILTRO DE INVENTARIO
    public $inventoryPeriod = 'all';
    public $inventoryDate;
    public $showInventoryCustomRange = false;
    public $loadingInventory = false;

    public $calculationInfo = [];

    public $inventoryValue = 0;
    public $totalStock = 0;
    public $totalActiveProducts = 0;
    public $totalProducts = 0;
    public $stockTotalActive = 0;

    public $totalCostOfGoodsSold = 0;

    public $auditResults = null;
    public $showAuditModal = false;

    protected $rules = [
        'startDate' => 'required|date',
        'endDate' => 'required|date|after_or_equal:startDate',
        'customerIds' => 'nullable|array',
        'customerIds.*' => 'exists:users,id',
        'productIds' => 'nullable|array',
        'productIds.*' => 'exists:products,id',
        'inventoryDate' => 'nullable|date',
    ];

    public $stats = [
        'total_sales' => 0,
        'total_orders' => 0,
        'avg_order' => 0,
        'total_products_sold' => 0,
        'total_cost_goods_sold' => 0,
        'total_profit' => 0,
        'top_customers' => [],
        'top_products' => [],
    ];

    public $userRegistrations = [];
    public $orderRegistrations = [];
    public $ordersByUser = [];

    const CACHE_TTL = 3600;
    const CACHE_PREFIX = 'inventory_stats_';

    /** Fecha de inicio del histórico completo de la tienda */
    const HISTORY_START = '2025-07-01';

    public function mount()
    {
        // Default seguro para carga inicial (rápido en móvil)
        $this->dateRange = '30d';
        $this->startDate = now()->subDays(30)->format('Y-m-d');
        $this->endDate   = now()->format('Y-m-d');

        $this->inventoryPeriod = 'all';
        $this->inventoryDate = null;
        $this->showInventoryCustomRange = false;

        // Precargar SOLO id + name (arrays planos)
        $this->customersList = User::query()
            ->select('id', 'name')
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                  ->from('orders')
                  ->whereColumn('orders.user_id', 'users.id');
            })
            ->orderBy('name')
            ->get()
            ->toArray();

        $this->productsList = Product::query()
            ->select('id', 'name')
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                  ->from('order_details')
                  ->whereColumn('order_details.product_id', 'products.id');
            })
            ->orderBy('name')
            ->get()
            ->toArray();

        $this->loadStats();
    }

    // ============================================
    // PRESETS DE RANGO DE FECHAS
    // ============================================

    /**
     * Cambia el rango de fechas y recarga las estadísticas.
     * El preset "all" es el que reproduce el comportamiento anterior
     * (ver histórico completo desde HISTORY_START).
     */
    public function setDateRange($range)
    {
        $this->endDate = now()->format('Y-m-d');

        switch ($range) {
            case '7d':
                $this->startDate = now()->subDays(7)->format('Y-m-d');
                break;
            case '30d':
                $this->startDate = now()->subDays(30)->format('Y-m-d');
                break;
            case 'month':
                $this->startDate = now()->startOfMonth()->format('Y-m-d');
                break;
            case 'year':
                $this->startDate = now()->startOfYear()->format('Y-m-d');
                break;
            case 'all':
                $this->startDate = self::HISTORY_START;
                break;
            default:
                // Rango desconocido: no hacer nada
                return;
        }

        $this->dateRange = $range;
        $this->loadStats();
    }

    /**
     * Detecta si las fechas actuales coinciden con algún preset.
     * Así, si el usuario escribe las fechas a mano y coinciden con
     * "últimos 30 días", el botón correspondiente se marca como activo.
     */
    protected function detectDateRange(): void
    {
        $today = now()->format('Y-m-d');

        // Si el endDate no es hoy, forzosamente es un rango custom
        if ($this->endDate !== $today) {
            $this->dateRange = 'custom';
            return;
        }

        $presets = [
            '7d'    => now()->subDays(7)->format('Y-m-d'),
            '30d'   => now()->subDays(30)->format('Y-m-d'),
            'month' => now()->startOfMonth()->format('Y-m-d'),
            'year'  => now()->startOfYear()->format('Y-m-d'),
            'all'   => self::HISTORY_START,
        ];

        foreach ($presets as $key => $date) {
            if ($this->startDate === $date) {
                $this->dateRange = $key;
                return;
            }
        }

        $this->dateRange = 'custom';
    }

    // ============================================
    // ACCIONES DE INVENTARIO
    // ============================================

    public function setInventoryPeriod($period)
    {
        $this->loadingInventory = true;
        $this->inventoryPeriod = $period;

        if ($period === 'all') {
            $this->showInventoryCustomRange = false;
            $this->inventoryDate = null;
        }

        $this->loadInventoryStats();
    }

    public function toggleInventoryCustomRange()
    {
        $this->showInventoryCustomRange = !$this->showInventoryCustomRange;

        if ($this->showInventoryCustomRange) {
            $this->inventoryPeriod = 'custom';
            if (!$this->inventoryDate) {
                $this->inventoryDate = Carbon::now()->format('Y-m-d');
            }
        } else {
            $this->inventoryPeriod = 'all';
            $this->inventoryDate = null;
            $this->loadInventoryStats();
        }
    }

    public function applyInventoryCustomRange()
    {
        $this->validate([
            'inventoryDate' => 'required|date',
        ]);

        $this->loadingInventory = true;
        $this->inventoryPeriod = 'custom';
        $this->loadInventoryStats();
    }

    public function refreshInventoryCache()
    {
        Cache::forget($this->generateCacheKey());
        $this->loadInventoryStats();

        $this->dispatch('swal', [
            'title' => 'Cache limpiado',
            'text'  => 'Los datos de inventario han sido recalculados',
            'icon'  => 'success',
            'timer' => 3000,
        ]);
    }

    // ============================================
    // ESTADÍSTICAS DE VENTAS (AGREGACIÓN EN SQL)
    // ============================================

    public function loadStats()
    {
        $this->validate();
        $this->detectDateRange();

        try {
            $startUtc = Carbon::parse($this->startDate)->startOfDay()->timezone('UTC');
            $endUtc   = Carbon::parse($this->endDate)->endOfDay()->timezone('UTC');

            // ----- Query base con filtros (reutilizable) -----
            $baseQuery = OrderDetail::query()
                ->join('orders', 'order_details.order_id', '=', 'orders.id')
                ->whereBetween('orders.created_at', [$startUtc, $endUtc]);

            if (!empty($this->customerIds)) {
                $baseQuery->whereIn('orders.user_id', $this->customerIds);
            }
            if (!empty($this->productIds)) {
                $baseQuery->whereIn('order_details.product_id', $this->productIds);
            }

            // ----- Totales generales (1 query) -----
            $totals = (clone $baseQuery)->selectRaw('
                COALESCE(SUM(order_details.total_price), 0) AS total_sales,
                COUNT(DISTINCT orders.id) AS total_orders,
                COALESCE(SUM(order_details.quantity), 0) AS total_products_sold
            ')->first();

            $totalSales        = (float) $totals->total_sales;
            $orderCount        = (int)   $totals->total_orders;
            $avgOrder          = $orderCount > 0 ? $totalSales / $orderCount : 0;
            $totalProductsSold = (float) $totals->total_products_sold;

            // ----- Costo de productos vendidos (1 query) -----
            $totalCostOfGoodsSold = (float) (clone $baseQuery)
                ->join('products', 'order_details.product_id', '=', 'products.id')
                ->selectRaw('
                    COALESCE(SUM(
                        CASE
                            WHEN order_details.cost_total IS NOT NULL AND order_details.cost_total > 0
                                THEN order_details.cost_total
                            WHEN products.list_price > 0 AND products.cost_unit > 0
                                THEN order_details.total_price * (products.cost_unit / products.list_price)
                            ELSE order_details.quantity * products.cost_unit
                        END
                    ), 0) AS total_cost
                ')
                ->value('total_cost');
            $totalCostOfGoodsSold = (float) $totalCostOfGoodsSold;

            // ----- Top 10 productos (1 query) -----
            $topProducts = (clone $baseQuery)
                ->join('products', 'order_details.product_id', '=', 'products.id')
                ->select(
                    'products.id as product_id',
                    'products.name as product_name',
                    DB::raw('SUM(order_details.quantity) as quantity_sold'),
                    DB::raw('SUM(order_details.total_price) as revenue'),
                    DB::raw('SUM(
                        CASE
                            WHEN order_details.cost_total IS NOT NULL AND order_details.cost_total > 0
                                THEN order_details.cost_total
                            WHEN products.list_price > 0 AND products.cost_unit > 0
                                THEN order_details.total_price * (products.cost_unit / products.list_price)
                            ELSE order_details.quantity * products.cost_unit
                        END
                    ) as cost')
                )
                ->groupBy('products.id', 'products.name')
                ->orderByDesc('quantity_sold')
                ->limit(10)
                ->get()
                ->map(function ($row) {
                    $revenue = (float) $row->revenue;
                    $cost    = (float) $row->cost;
                    return [
                        'product' => [
                            'id'   => (int) $row->product_id,
                            'name' => $row->product_name ?? 'Producto eliminado',
                        ],
                        'quantity_sold' => (float) $row->quantity_sold,
                        'revenue'       => $revenue,
                        'cost'          => $cost,
                        'profit'        => $revenue - $cost,
                        'margin'        => $revenue > 0 ? (($revenue - $cost) / $revenue) * 100 : 0,
                    ];
                })
                ->toArray();

            // ----- Top 10 clientes (1 query) -----
            $topCustomers = (clone $baseQuery)
                ->join('users', 'orders.user_id', '=', 'users.id')
                ->select(
                    'users.id as user_id',
                    'users.name as user_name',
                    DB::raw('COUNT(DISTINCT orders.id) as order_count'),
                    DB::raw('SUM(order_details.total_price) as total_spent')
                )
                ->groupBy('users.id', 'users.name')
                ->orderByDesc('total_spent')
                ->limit(10)
                ->get()
                ->map(fn ($row) => [
                    'customer' => [
                        'id'   => (int) $row->user_id,
                        'name' => $row->user_name,
                    ],
                    'order_count' => (int) $row->order_count,
                    'total_spent' => (float) $row->total_spent,
                ])
                ->toArray();

            // ----- Datos para gráficas -----
            $this->userRegistrations  = $this->getUserRegistrations($startUtc, $endUtc);
            $this->orderRegistrations = $this->getOrderRegistrationsFiltered($startUtc, $endUtc);
            $this->ordersByUser       = $this->getOrdersByUserFiltered($startUtc, $endUtc);

            // ----- Inventario -----
            $this->loadInventoryStats();

            // ----- Advertencia de datos -----
            if ($totalSales > 0 && $totalCostOfGoodsSold > $totalSales) {
                $this->dispatch('swal', [
                    'title' => '⚠️ Advertencia de Datos',
                    'html'  => "El costo de productos vendidos (<strong>$" . number_format($totalCostOfGoodsSold, 2) . "</strong>)
                            es mayor que las ventas (<strong>$" . number_format($totalSales, 2) . "</strong>).<br><br>
                            Esto indica que algunos productos tienen el <strong>cost_unit</strong> mal configurado.<br>
                            Revisa la auditoría de costos.",
                    'icon'  => 'warning',
                    'confirmButtonText' => 'Entendido',
                ]);
            }

            $this->stats = [
                'total_sales'           => $totalSales,
                'total_orders'          => $orderCount,
                'avg_order'             => $avgOrder,
                'total_products_sold'   => $totalProductsSold,
                'total_cost_goods_sold' => $totalCostOfGoodsSold,
                'total_profit'          => $totalSales - $totalCostOfGoodsSold,
                'top_customers'         => $topCustomers,
                'top_products'          => $topProducts,
            ];

            $this->dispatch('statsUpdated', data: [
                'userRegistrations'  => $this->userRegistrations,
                'orderRegistrations' => $this->orderRegistrations,
                'ordersByUser'       => $this->ordersByUser,
            ]);

        } catch (\Exception $e) {
            logger()->error("Error al cargar estadísticas: " . $e->getMessage());
            logger()->error($e->getTraceAsString());
            $this->dispatch('error', ['message' => 'Error al cargar los datos: ' . $e->getMessage()]);
        } finally {
            $this->loadingInventory = false;
        }
    }

    // ============================================
    // DATOS PARA GRÁFICAS
    // ============================================

    protected function getOrderRegistrationsFiltered($startUtc, $endUtc)
    {
        $query = OrderDetail::query()
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$startUtc, $endUtc])
            ->select(
                DB::raw('DATE(orders.created_at) as date'),
                DB::raw('COUNT(DISTINCT orders.id) as count')
            )
            ->groupBy('date')
            ->orderBy('date');

        if (!empty($this->customerIds)) {
            $query->whereIn('orders.user_id', $this->customerIds);
        }
        if (!empty($this->productIds)) {
            $query->whereIn('order_details.product_id', $this->productIds);
        }

        return $query->get()
            ->mapWithKeys(fn ($item) => [$item->date => (int) $item->count])
            ->toArray();
    }

    protected function getOrdersByUserFiltered($startUtc, $endUtc)
    {
        $query = OrderDetail::query()
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->whereBetween('orders.created_at', [$startUtc, $endUtc])
            ->select(
                'users.id as user_id',
                'users.name as user_name',
                DB::raw('COUNT(DISTINCT orders.id) as order_count')
            )
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('order_count')
            ->limit(10);

        if (!empty($this->customerIds)) {
            $query->whereIn('orders.user_id', $this->customerIds);
        }
        if (!empty($this->productIds)) {
            $query->whereIn('order_details.product_id', $this->productIds);
        }

        return $query->get()
            ->map(fn ($item) => [
                'user'        => $item->user_name ?? 'Usuario #' . $item->user_id,
                'order_count' => (int) $item->order_count,
            ])
            ->toArray();
    }

    protected function getUserRegistrations($startUtc, $endUtc)
    {
        return User::query()
            ->whereBetween('created_at', [$startUtc, $endUtc])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->mapWithKeys(fn ($item) => [$item->date => (int) $item->count])
            ->toArray();
    }

    // ============================================
    // INVENTARIO (AGREGACIÓN EN SQL)
    // ============================================

    protected function loadInventoryStats()
    {
        try {
            $cacheKey = $this->generateCacheKey();

            $stats = Cache::remember($cacheKey, self::CACHE_TTL, function () {
                return $this->calculateInventoryStats();
            });

            $this->inventoryValue      = $stats['inventory_value'];
            $this->totalStock          = $stats['total_stock'];
            $this->stockTotalActive    = $stats['active_stock'];
            $this->totalProducts       = $stats['total_products'];
            $this->totalActiveProducts = $stats['active_products'];
            $this->calculationInfo     = $stats['calculation_info'] ?? [];

        } catch (\Exception $e) {
            logger()->error("Error al cargar estadísticas de inventario: " . $e->getMessage());
            $this->loadFallbackStats();
        } finally {
            $this->loadingInventory = false;
        }
    }

    protected function calculateInventoryStats()
    {
        $startTime = microtime(true);

        if ($this->inventoryPeriod === 'all' || !$this->inventoryDate) {
            $row = DB::table('products')->selectRaw('
                COALESCE(SUM(stock * cost_unit), 0) AS inventory_value,
                COALESCE(SUM(stock), 0) AS total_stock,
                COALESCE(SUM(CASE WHEN active = 1 THEN stock ELSE 0 END), 0) AS active_stock,
                COUNT(*) AS total_products,
                COALESCE(SUM(CASE WHEN active = 1 THEN 1 ELSE 0 END), 0) AS active_products
            ')->first();

            return [
                'inventory_value' => (float) $row->inventory_value,
                'total_stock'     => (float) $row->total_stock,
                'active_stock'    => (float) $row->active_stock,
                'total_products'  => (int)   $row->total_products,
                'active_products' => (int)   $row->active_products,
                'calculation_info' => [
                    'mode'               => 'general',
                    'products_processed' => (int) $row->total_products,
                    'execution_time'     => round(microtime(true) - $startTime, 2),
                ],
            ];
        }

        $date = Carbon::parse($this->inventoryDate)->endOfDay()->timezone('UTC');

        $latestIdsSub = DB::table('product_stock_movements')
            ->where('created_at', '<=', $date)
            ->select('product_id', DB::raw('MAX(id) as last_id'))
            ->groupBy('product_id');

        $row = DB::table('products as p')
            ->joinSub($latestIdsSub, 'lm', 'lm.product_id', '=', 'p.id')
            ->join('product_stock_movements as m', 'm.id', '=', 'lm.last_id')
            ->selectRaw('
                COALESCE(SUM(m.stock_despues * p.cost_unit), 0) AS inventory_value,
                COALESCE(SUM(m.stock_despues), 0) AS total_stock,
                COALESCE(SUM(CASE WHEN p.active = 1 AND m.stock_despues > 0 THEN m.stock_despues ELSE 0 END), 0) AS active_stock,
                COUNT(*) AS total_products,
                COALESCE(SUM(CASE WHEN p.active = 1 AND m.stock_despues > 0 THEN 1 ELSE 0 END), 0) AS active_products
            ')
            ->first();

        return [
            'inventory_value' => (float) ($row->inventory_value ?? 0),
            'total_stock'     => (float) ($row->total_stock ?? 0),
            'active_stock'    => (float) ($row->active_stock ?? 0),
            'total_products'  => (int)   ($row->total_products ?? 0),
            'active_products' => (int)   ($row->active_products ?? 0),
            'calculation_info' => [
                'mode'               => 'historical',
                'date'               => $this->inventoryDate,
                'products_processed' => (int) ($row->total_products ?? 0),
                'execution_time'     => round(microtime(true) - $startTime, 2),
            ],
        ];
    }

    protected function loadFallbackStats()
    {
        try {
            $row = DB::table('products')->selectRaw('
                COALESCE(SUM(stock * cost_unit), 0) AS inventory_value,
                COALESCE(SUM(stock), 0) AS total_stock,
                COALESCE(SUM(CASE WHEN active = 1 THEN stock ELSE 0 END), 0) AS active_stock,
                COUNT(*) AS total_products,
                COALESCE(SUM(CASE WHEN active = 1 THEN 1 ELSE 0 END), 0) AS active_products
            ')->first();

            $this->inventoryValue      = (float) $row->inventory_value;
            $this->totalStock          = (float) $row->total_stock;
            $this->stockTotalActive    = (float) $row->active_stock;
            $this->totalProducts       = (int)   $row->total_products;
            $this->totalActiveProducts = (int)   $row->active_products;

            $this->calculationInfo = [
                'mode'    => 'fallback',
                'message' => 'Usando datos actuales (fallback)',
            ];
        } catch (\Exception $e) {
            $this->inventoryValue      = 0;
            $this->totalStock          = 0;
            $this->stockTotalActive    = 0;
            $this->totalProducts       = 0;
            $this->totalActiveProducts = 0;

            $this->calculationInfo = [
                'mode'    => 'error',
                'message' => 'Error al calcular estadísticas',
            ];
        }
    }

    protected function generateCacheKey()
    {
        $params = [
            'period' => $this->inventoryPeriod,
            'date'   => $this->inventoryDate ?? 'all',
        ];

        return self::CACHE_PREFIX . md5(json_encode($params));
    }

    // ============================================
    // RENDER (SIN CONSULTAS)
    // ============================================

    public function render()
    {
        return view('livewire.sales-statistics', [
            'customers' => $this->customersList,
            'products'  => $this->productsList,
        ]);
    }

    // ============================================
    // AUDITORÍA EXHAUSTIVA DE COSTOS
    // ============================================

    public function auditCostAnomalies()
    {
        try {
            $startUtc = Carbon::parse($this->startDate)->startOfDay()->timezone('UTC');
            $endUtc   = Carbon::parse($this->endDate)->endOfDay()->timezone('UTC');

            $query = OrderDetail::query()
                ->join('orders', 'order_details.order_id', '=', 'orders.id')
                ->join('products', 'order_details.product_id', '=', 'products.id')
                ->whereBetween('orders.created_at', [$startUtc, $endUtc])
                ->select(
                    'products.id',
                    'products.name',
                    'products.sku',
                    'products.cost_unit',
                    'products.list_price',
                    'products.stock',
                    DB::raw('SUM(order_details.quantity) as total_quantity'),
                    DB::raw('SUM(order_details.total_price) as total_sales'),
                    DB::raw('SUM(order_details.quantity * order_details.unit_price) as total_sales_calc'),
                    DB::raw('SUM(order_details.quantity * products.cost_unit) as total_cost_incorrect'),
                    DB::raw('SUM(
                        CASE
                            WHEN order_details.cost_total IS NOT NULL AND order_details.cost_total > 0
                            THEN order_details.cost_total
                            WHEN products.list_price > 0 AND products.cost_unit > 0
                            THEN order_details.total_price * (products.cost_unit / products.list_price)
                            ELSE order_details.quantity * products.cost_unit
                        END
                    ) as total_cost_correct'),
                    DB::raw('AVG(order_details.cost_unit) as cost_unit_historical'),
                    DB::raw('COUNT(CASE WHEN order_details.cost_total IS NOT NULL THEN 1 END) as orders_with_historical_cost'),
                    DB::raw('COUNT(*) as total_order_lines'),
                    DB::raw('MIN(order_details.unit_price) as min_unit_price'),
                    DB::raw('MAX(order_details.unit_price) as max_unit_price'),
                    DB::raw('COUNT(DISTINCT order_details.order_id) as order_count')
                )
                ->groupBy(
                    'products.id',
                    'products.name',
                    'products.sku',
                    'products.cost_unit',
                    'products.list_price',
                    'products.stock'
                );

            if (!empty($this->productIds)) {
                $query->whereIn('order_details.product_id', $this->productIds);
            }
            if (!empty($this->customerIds)) {
                $query->whereIn('orders.user_id', $this->customerIds);
            }

            $results = $query->get()->map(function ($item) {
                $costUnit = $item->cost_unit_historical !== null
                    ? (float) $item->cost_unit_historical
                    : (float) $item->cost_unit;

                $listPrice          = (float) $item->list_price;
                $totalSales         = (float) $item->total_sales;
                $totalSalesCalc     = (float) $item->total_sales_calc;
                $totalCostCorrect   = (float) $item->total_cost_correct;
                $totalCostIncorrect = (float) $item->total_cost_incorrect;
                $quantity           = (float) $item->total_quantity;
                $minUnitPrice       = (float) $item->min_unit_price;
                $maxUnitPrice       = (float) $item->max_unit_price;

                $unitPriceReal  = $quantity > 0 ? $totalSales / $quantity : 0;
                $unitRatio      = ($listPrice > 0 && $unitPriceReal > 0) ? $unitPriceReal / $listPrice : 1;
                $costPriceRatio = $listPrice > 0 ? $costUnit / $listPrice : 0;
                $margin         = $totalSales > 0 ? (($totalSales - $totalCostCorrect) / $totalSales) * 100 : 0;
                $salesIntegrity = abs($totalSales - $totalSalesCalc);

                $anomalies = [];

                if ($listPrice <= 0 && $quantity > 0) {
                    $anomalies[] = ['type' => 'list_price_missing', 'severity' => 'CRITICAL', 'label' => 'list_price = 0 (no se puede calcular margen)'];
                }
                if ($costUnit > $listPrice && $listPrice > 0) {
                    $anomalies[] = ['type' => 'cost_gt_price', 'severity' => 'CRITICAL', 'label' => 'cost_unit > list_price (costo mayor al precio)'];
                }
                if ($quantity > 0 && $unitPriceReal <= 0) {
                    $anomalies[] = ['type' => 'zero_unit_price', 'severity' => 'CRITICAL', 'label' => 'unit_price = 0 con cantidad > 0 (venta gratis)'];
                }
                if ($costUnit <= 0 && $quantity > 0) {
                    $anomalies[] = ['type' => 'cost_unit_missing', 'severity' => 'HIGH', 'label' => 'cost_unit = 0 (producto gratis)'];
                }
                if ($listPrice > 0 && $unitRatio > 0 && $unitRatio < 0.1) {
                    $anomalies[] = ['type' => 'unit_mismatch_low', 'severity' => 'HIGH', 'label' => 'unit_price < list_price × 0.1 (unidades distintas)'];
                }
                if ($listPrice > 0 && $unitRatio > 10) {
                    $anomalies[] = ['type' => 'unit_mismatch_high', 'severity' => 'HIGH', 'label' => 'unit_price > list_price × 10 (unidades distintas)'];
                }
                if ($salesIntegrity > 1) {
                    $anomalies[] = ['type' => 'sales_integrity', 'severity' => 'HIGH', 'label' => 'total_price ≠ quantity × unit_price (data corrupta)'];
                }
                if ($costUnit > 1000) {
                    $anomalies[] = ['type' => 'cost_absurd', 'severity' => 'HIGH', 'label' => 'cost_unit > $1,000 (probable error de captura)'];
                }
                if ($listPrice > 10000) {
                    $anomalies[] = ['type' => 'price_absurd', 'severity' => 'HIGH', 'label' => 'list_price > $10,000 (probable error de captura)'];
                }
                if ($margin < -10 && $margin > -1000 && $listPrice > 0) {
                    $anomalies[] = ['type' => 'negative_margin', 'severity' => 'HIGH', 'label' => 'Margen negativo < -10% (vende bajo costo)'];
                }
                if ($totalSales > 0 && $totalCostIncorrect > $totalSales * 3 && $totalCostCorrect < $totalCostIncorrect * 0.5) {
                    $anomalies[] = ['type' => 'huge_overhead', 'severity' => 'HIGH', 'label' => 'quantity × cost_unit > 3x ventas (unidades mezcladas)'];
                }
                if ($margin > 95 && $margin <= 100) {
                    $anomalies[] = ['type' => 'very_high_margin', 'severity' => 'MEDIUM', 'label' => 'Margen > 95% (posible unidad mal configurada)'];
                }
                if ($minUnitPrice > 0 && $maxUnitPrice > 0 && $minUnitPrice < $maxUnitPrice * 0.5) {
                    $anomalies[] = ['type' => 'price_variation', 'severity' => 'MEDIUM', 'label' => 'El precio de venta varía > 50% entre órdenes'];
                }
                if ($costPriceRatio > 0.95 && $costPriceRatio <= 1) {
                    $anomalies[] = ['type' => 'tight_margin', 'severity' => 'LOW', 'label' => 'Margen muy ajustado (< 5%)'];
                }

                $severityRank = ['CRITICAL' => 4, 'HIGH' => 3, 'MEDIUM' => 2, 'LOW' => 1];
                $maxSeverity = 'LOW';
                foreach ($anomalies as $a) {
                    if ($severityRank[$a['severity']] > $severityRank[$maxSeverity]) {
                        $maxSeverity = $a['severity'];
                    }
                }

                $suggestedCost = null;
                if (in_array('cost_gt_price', array_column($anomalies, 'type')) && $listPrice > 0) {
                    $suggestedCost = round($listPrice * 0.90, 2);
                } elseif (in_array('cost_unit_missing', array_column($anomalies, 'type')) && $listPrice > 0) {
                    $suggestedCost = round($listPrice * 0.70, 2);
                } elseif (in_array('cost_absurd', array_column($anomalies, 'type')) && $listPrice > 0) {
                    $suggestedCost = round($listPrice * 0.85, 2);
                }

                $item->unit_price_real      = $unitPriceReal;
                $item->unit_ratio           = $unitRatio;
                $item->cost_price_ratio     = $costPriceRatio;
                $item->margin               = $margin;
                $item->sales_integrity_diff = $salesIntegrity;
                $item->cost_difference      = $totalCostIncorrect - $totalCostCorrect;
                $item->anomalies            = $anomalies;
                $item->anomaly_types        = array_column($anomalies, 'type');
                $item->anomaly_labels       = array_column($anomalies, 'label');
                $item->severity             = $maxSeverity;
                $item->is_anomaly           = count($anomalies) > 0;
                $item->suggested_cost       = $suggestedCost;
                $item->cost_unit            = $costUnit;

                return $item;
            });

            $severityWeight = ['CRITICAL' => 1e9, 'HIGH' => 1e6, 'MEDIUM' => 1e3, 'LOW' => 1];
            $anomalies = $results->filter(fn ($item) => $item->is_anomaly)
                ->sortByDesc(fn ($item) => $severityWeight[$item->severity] + abs($item->cost_difference))
                ->values();

            $statsBySeverity = [
                'CRITICAL' => $results->filter(fn ($i) => $i->severity === 'CRITICAL' && $i->is_anomaly)->count(),
                'HIGH'     => $results->filter(fn ($i) => $i->severity === 'HIGH'     && $i->is_anomaly)->count(),
                'MEDIUM'   => $results->filter(fn ($i) => $i->severity === 'MEDIUM'   && $i->is_anomaly)->count(),
                'LOW'      => $results->filter(fn ($i) => $i->severity === 'LOW'      && $i->is_anomaly)->count(),
                'OK'       => $results->filter(fn ($i) => !$i->is_anomaly)->count(),
            ];

            $statsByType = [];
            foreach ($results as $item) {
                foreach ($item->anomaly_types as $type) {
                    if (!isset($statsByType[$type])) {
                        $statsByType[$type] = ['count' => 0, 'impact' => 0, 'label' => ''];
                    }
                    $statsByType[$type]['count']++;
                    $statsByType[$type]['impact'] += abs($item->cost_difference);
                    foreach ($item->anomalies as $a) {
                        if ($a['type'] === $type) {
                            $statsByType[$type]['label'] = $a['label'];
                            break;
                        }
                    }
                }
            }
            uasort($statsByType, fn ($a, $b) => $b['impact'] <=> $a['impact']);

            $totalSales         = $results->sum('total_sales');
            $totalCostCorrect   = $results->sum('total_cost_correct');
            $totalCostIncorrect = $results->sum('total_cost_incorrect');

            $cleanProducts         = $results->filter(fn ($i) => !$i->is_anomaly);
            $totalSalesClean       = $cleanProducts->sum('total_sales');
            $totalCostCorrectClean = $cleanProducts->sum('total_cost_correct');

            $ordersWithHistory = $results->sum('orders_with_historical_cost');
            $totalOrderLines   = $results->sum('total_order_lines');
            $historyCoverage   = $totalOrderLines > 0
                ? ($ordersWithHistory / $totalOrderLines) * 100
                : 0;

            $this->auditResults = [
                'total_sales'            => $totalSales,
                'total_cost_correct'     => $totalCostCorrect,
                'total_cost_incorrect'   => $totalCostIncorrect,
                'total_difference'       => $totalCostIncorrect - $totalCostCorrect,
                'real_margin'            => $totalSales > 0 ? (($totalSales - $totalCostCorrect) / $totalSales) * 100 : 0,
                'clean_sales'            => $totalSalesClean,
                'clean_cost'             => $totalCostCorrectClean,
                'clean_margin'           => $totalSalesClean > 0 ? (($totalSalesClean - $totalCostCorrectClean) / $totalSalesClean) * 100 : 0,
                'anomalies_count'        => $anomalies->count(),
                'total_products'         => $results->count(),
                'stats_by_severity'      => $statsBySeverity,
                'stats_by_type'          => $statsByType,
                'orders_with_history'    => $ordersWithHistory,
                'total_orders'           => $totalOrderLines,
                'history_coverage'       => $historyCoverage,
                'anomalies'              => $anomalies->take(300)->map(fn ($item) => [
                    'id'                    => $item->id,
                    'name'                  => $item->name,
                    'sku'                   => $item->sku,
                    'severity'              => $item->severity,
                    'anomaly_labels'        => $item->anomaly_labels,
                    'suggested_cost'        => $item->suggested_cost,
                    'cost_unit'             => (float) $item->cost_unit,
                    'list_price'            => (float) $item->list_price,
                    'unit_price_real'       => $item->unit_price_real,
                    'unit_ratio'            => $item->unit_ratio,
                    'total_quantity'        => (float) $item->total_quantity,
                    'total_sales'           => (float) $item->total_sales,
                    'total_cost_correct'    => (float) $item->total_cost_correct,
                    'total_cost_incorrect'  => (float) $item->total_cost_incorrect,
                    'cost_difference'       => (float) $item->cost_difference,
                    'margin'                => $item->margin,
                ])->toArray(),
            ];

            $this->showAuditModal = true;

            logger()->info('Audit ejecutado', [
                'anomalies_count'  => $anomalies->count(),
                'total_products'   => $results->count(),
                'history_coverage' => round($historyCoverage, 2),
                'stats'            => $statsBySeverity,
            ]);

        } catch (\Exception $e) {
            logger()->error('Error en auditCostAnomalies: ' . $e->getMessage());
            logger()->error($e->getTraceAsString());
            $this->auditResults = ['error' => $e->getMessage(), 'anomalies' => []];
            $this->showAuditModal = true;
        }
    }

    public function closeAuditModal()
    {
        $this->showAuditModal = false;
        $this->auditResults = null;
    }
}
