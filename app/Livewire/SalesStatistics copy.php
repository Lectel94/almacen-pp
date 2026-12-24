<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\{Order, User, OrderDetail, Product, ProductStockMovements};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SalesStatistics extends Component
{
    public $startDate;
    public $endDate;
    public $customerId = null;
    public $productId = null;

    public $customerIds = [];
    public $productIds = [];

    // NUEVAS PROPIEDADES PARA FILTRO DE INVENTARIO
    public $inventoryPeriod = 'all'; // all, today, week, month, quarter, year, custom
    public $inventoryStartDate;
    public $inventoryEndDate;
    public $showInventoryCustomRange = false;

    public $inventoryValue = 0;
    public $totalStock = 0;
    public $totalActiveProducts = 0;
    public $totalProducts = 0;
    public $stockTotalActive = 0;

    protected $rules = [
        'startDate' => 'required|date',
        'endDate' => 'required|date|after_or_equal:startDate',
        'customerIds' => 'nullable|array',
        'customerIds.*' => 'exists:users,id',
        'productIds' => 'nullable|array',
        'productIds.*' => 'exists:products,id',
    ];

    public $stats = [
        'total_sales' => 0,
        'total_orders' => 0,
        'avg_order' => 0,
        'total_products_sold' => 0,
        'top_customers' => [],
        'top_products' => []
    ];

    // Nuevas propiedades para las gráficas
    public $userRegistrations = [];
    public $orderRegistrations = [];
    public $ordersByUser = [];

    public function mount()
    {
        $this->startDate = '2025-07-01';
        $this->endDate = now()->format('Y-m-d');

        // Inicializar filtros de inventario
        $this->inventoryPeriod = 'all';
        $this->inventoryStartDate = null;
        $this->inventoryEndDate = null;

        $this->loadStats();
    }

    // NUEVO MÉTODO: Cambiar período de inventario
    public function setInventoryPeriod($period)
    {
        $this->inventoryPeriod = $period;
        $this->showInventoryCustomRange = false;
        $now = Carbon::now();

        switch ($period) {
            case 'all':
                $this->inventoryStartDate = null;
                $this->inventoryEndDate = null;
                break;
            case 'today':
                $this->inventoryStartDate = $now->format('Y-m-d');
                $this->inventoryEndDate = $now->format('Y-m-d');
                break;
            case 'week':
                $this->inventoryStartDate = $now->startOfWeek()->format('Y-m-d');
                $this->inventoryEndDate = $now->endOfWeek()->format('Y-m-d');
                break;
            case 'month':
                $this->inventoryStartDate = $now->startOfMonth()->format('Y-m-d');
                $this->inventoryEndDate = $now->format('Y-m-d');
                break;
            case 'quarter':
                $this->inventoryStartDate = $now->startOfQuarter()->format('Y-m-d');
                $this->inventoryEndDate = $now->format('Y-m-d');
                break;
            case 'year':
                $this->inventoryStartDate = $now->startOfYear()->format('Y-m-d');
                $this->inventoryEndDate = $now->format('Y-m-d');
                break;
        }

        $this->loadInventoryStats();
    }

    // NUEVO MÉTODO: Mostrar/ocultar rango personalizado
    public function toggleInventoryCustomRange()
    {
        $this->showInventoryCustomRange = !$this->showInventoryCustomRange;
        if ($this->showInventoryCustomRange) {
            $this->inventoryPeriod = 'custom';
            if (!$this->inventoryStartDate) {
                $this->inventoryStartDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            }
            if (!$this->inventoryEndDate) {
                $this->inventoryEndDate = Carbon::now()->format('Y-m-d');
            }
        } else {
            $this->inventoryPeriod = 'all';
            $this->inventoryStartDate = null;
            $this->inventoryEndDate = null;
            $this->loadInventoryStats();
        }
    }

    // NUEVO MÉTODO: Aplicar rango personalizado
    public function applyInventoryCustomRange()
    {
        $this->validate([
            'inventoryStartDate' => 'required|date',
            'inventoryEndDate' => 'required|date|after_or_equal:inventoryStartDate',
        ]);
        $this->inventoryPeriod = 'custom';
        $this->loadInventoryStats();
    }

    public function loadStats()
    {
        $this->validate();

        try {
            // Fechas de entrada (local del usuario) convertidas a UTC para la consulta
            $startUtc = Carbon::parse($this->startDate)->startOfDay()->timezone('UTC');
            $endUtc   = Carbon::parse($this->endDate)->endOfDay()->timezone('UTC');

            // Consulta base de órdenes
            $ordersQuery = Order::with(['user', 'orderDetails.product'])
                ->whereBetween('created_at', [$startUtc, $endUtc])
                ->orderBy('created_at');

            if (!empty($this->customerIds)) {
                $ordersQuery->whereIn('user_id', $this->customerIds);
            }

            $orders = $ordersQuery->get();

            // Estadísticas básicas
            $totalSales = $orders->sum('total');
            $orderCount = $orders->count();

            // Estadísticas de productos vendidos
            $productStats = $this->getProductStats($startUtc, $endUtc);
            $totalProductsSold = $productStats['total_quantity'];

            // Cálculo de inventario (valor total) - AHORA CON FILTRO
            $this->loadInventoryStats();

            // Mantener compatibilidad con variables existentes
            $this->inventoryValue = $this->inventoryValue;
            $this->totalStock = $this->totalStock;
            $this->totalActiveProducts = $this->totalActiveProducts;
            $this->totalProducts = $this->totalProducts;
            $this->stockTotalActive = $this->stockTotalActive;

            // Obtener datos para las gráficas
            $this->userRegistrations = $this->getUserRegistrations($startUtc, $endUtc);
            $this->orderRegistrations = $this->getOrderRegistrations($startUtc, $endUtc);
            $this->ordersByUser = $this->getOrdersByUser($startUtc, $endUtc);

            $this->stats = [
                'total_sales' => $totalSales,
                'total_orders' => $orderCount,
                'avg_order' => $orderCount > 0 ? $totalSales / $orderCount : 0,
                'total_products_sold' => $totalProductsSold,
                'top_customers' => $this->getTopCustomers($startUtc, $endUtc),
                'top_products' => $productStats['top_products'],
                'all_orders' => $orders
            ];
             $this->dispatch('statsUpdated');

        } catch (\Exception $e) {
            logger()->error("Error al cargar estadísticas: " . $e->getMessage());
            $this->dispatch('error', ['message' => 'Error al cargar los datos'.$e->getMessage()]);
        }
    }

    // NUEVO MÉTODO: Cargar estadísticas de inventario con filtro de período
    protected function loadInventoryStats()
    {
        // Determinar fechas para el filtro de inventario
        $startUtc = null;
        $endUtc = null;

        if ($this->inventoryStartDate && $this->inventoryEndDate) {
            $startUtc = Carbon::parse($this->inventoryStartDate)->startOfDay()->timezone('UTC');
            $endUtc = Carbon::parse($this->inventoryEndDate)->endOfDay()->timezone('UTC');
        }

        // Obtener productos según el período (si hay fechas definidas, filtrar por movimientos)
        $productsQuery = Product::query();

        if ($startUtc && $endUtc) {
            // Obtener IDs de productos que tuvieron movimientos en el período
            $productIds = ProductStockMovements::whereBetween('created_at', [$startUtc, $endUtc])
                ->distinct()
                ->pluck('product_id');

            // Si hay productos con movimientos, usarlos, si no, mostrar todos
            if ($productIds->isNotEmpty()) {
                $productsQuery->whereIn('id', $productIds);
            }
        }

        $products = $productsQuery->get();

        // Calcular estadísticas
        $this->inventoryValue = $products->sum(function($p) {
            return $p->stock * $p->cost_unit;
        });

        $this->totalStock = $products->sum('stock');
        $this->stockTotalActive = $products->where('active', true)->sum('stock');
        $this->totalProducts = $products->count();
        $this->totalActiveProducts = $products->where('active', true)->count();
    }

    // Métodos para obtener datos de las gráficas
    protected function getUserRegistrations($startUtc, $endUtc)
    {
        return User::whereBetween('created_at', [$startUtc, $endUtc])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->mapWithKeys(function($item) {
                return [$item->date => $item->count];
            })
            ->toArray();
    }

    protected function getOrderRegistrations($startUtc, $endUtc)
    {
        return Order::whereBetween('created_at', [$startUtc, $endUtc])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->mapWithKeys(function($item) {
                return [$item->date => $item->count];
            })
            ->toArray();
    }

    protected function getOrdersByUser($startUtc, $endUtc)
    {
        return Order::whereBetween('created_at', [$startUtc, $endUtc])
            ->selectRaw('user_id, COUNT(*) as order_count')
            ->with('user:id,name,email')
            ->groupBy('user_id')
            ->orderByDesc('order_count')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return [
                    'user' => $item->user->name ?? 'Usuario #' . $item->user_id,
                    'order_count' => $item->order_count
                ];
            })
            ->toArray();
    }

    protected function calculateStockTotalActive() {
        return Product::where('active', true)->sum('stock');
    }

    protected function calculateTotalStock() {
        return Product::sum('stock');
    }

    protected function calculateTotalActiveProducts() {
        return Product::where('active', true)->count();
    }

    protected function calculateTotalProducts() {
        return Product::all()->count();
    }

    protected function calculateInventoryValue()
    {
        return Product::query()
            ->select(DB::raw('SUM(stock * cost_unit) as total_value'))
            ->value('total_value') ?? 0;
    }

    protected function getProductStats($startUtc, $endUtc)
    {
        $productQuery = OrderDetail::join('orders', 'order_details.order_id', '=', 'orders.id')
            ->join('products', 'order_details.product_id', '=', 'products.id')
            ->select(
                'products.id',
                'products.name',
                DB::raw('SUM(order_details.quantity) as total_quantity'),
                DB::raw('SUM(order_details.quantity * order_details.unit_price) as total_revenue')
            )
            ->whereBetween('orders.updated_at', [$startUtc, $endUtc])
            ->groupBy('products.id', 'products.name');

        if (!empty($this->customerIds)) {
            $productQuery->whereIn('orders.user_id', $this->customerIds);
        }

        if (!empty($this->productIds)) {
            $productQuery->whereIn('order_details.product_id', $this->productIds);
        }

        $products = $productQuery->get();

        $totalQuantity = $products->sum('total_quantity');

        $topProducts = $products->sortByDesc('total_quantity')
            ->take(10)
            ->map(function($item) {
                return [
                    'product' => [
                        'id' => $item->id,
                        'name' => $item->name
                    ],
                    'quantity_sold' => $item->total_quantity,
                    'revenue' => $item->total_revenue
                ];
            });

        return [
            'total_quantity' => $totalQuantity,
            'top_products' => $topProducts
        ];
    }

    protected function getTopCustomers($startUtc, $endUtc)
    {
        $query = Order::query()
            ->selectRaw('user_id, COUNT(*) as order_count, SUM(total) as total_spent')
            ->whereBetween('updated_at', [$startUtc, $endUtc]);

        if (!empty($this->customerIds)) {
            $query->whereIn('user_id', $this->customerIds);
        }

        return $query
            ->groupBy('user_id')
            ->orderByDesc('total_spent')
            ->with('user')
            ->limit(10)
            ->get()
            ->map(function ($order) {
                return [
                    'customer' => $order->user,
                    'order_count' => $order->order_count,
                    'total_spent' => $order->total_spent,
                ];
            });
    }

    public function getProductSalesDetail()
    {
        $startUtc = Carbon::parse($this->startDate)->startOfDay()->timezone('UTC');
        $endUtc   = Carbon::parse($this->endDate)->endOfDay()->timezone('UTC');

        return OrderDetail::with(['order.user', 'product'])
            ->whereHas('order', function($query) use ($startUtc, $endUtc) {
                $query->whereBetween('created_at', [$startUtc, $endUtc]);
            })
            ->when($this->customerId, function($query) {
                $query->whereHas('order', function($q) {
                    $q->where('user_id', $this->customerId);
                });
            })
            ->when($this->productId, function($query) {
                $query->where('product_id', $this->productId);
            })
            ->get()
            ->groupBy('product_id')
            ->map(function($items, $productId) {
                $product = $items->first()->product;
                return [
                    'product_id' => $productId,
                    'product_name' => $product->name,
                    'total_quantity' => $items->sum('quantity'),
                    'total_revenue' => $items->sum(function($item) {
                        return $item->quantity * $item->unit_price;
                    }),
                    'unit_price_avg' => $items->avg('unit_price')
                ];
            })
            ->sortByDesc('total_quantity')
            ->values();
    }

    public function getRealOrdersFromDatabase()
    {
        return Order::whereBetween('created_at', [
            Carbon::parse($this->startDate)->startOfDay()->timezone('UTC'),
            Carbon::parse($this->endDate)->endOfDay()->timezone('UTC')
        ])
        ->when($this->customerId, fn($q) => $q->where('user_id', $this->customerId))
        ->get()
        ->map(fn($order) => [
            'id' => $order->id,
            'date' => $order->created_at->toDateTimeString(),
            'total' => $order->total
        ]);
    }

    public function render()
    {
        return view('livewire.sales-statistics', [
            'customers' => User::has('orders')->get(),
            'products' => Product::has('orderDetails')->get()
        ]);
    }
}
