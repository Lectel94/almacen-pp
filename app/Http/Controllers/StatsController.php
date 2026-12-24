<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function index()
    {
        $fechaInicio = Carbon::now()->subMonth(); // período ejemplo: último mes
        $fechaFin = Carbon::now();

        // 1. Total ventas y ganancias
        $totalVentas = $this->getTotalVentas($fechaInicio, $fechaFin);
        $totalGanancias = $this->getTotalGanancias($fechaInicio, $fechaFin);

        // 2. Productos más vendidos
        $topProductos = $this->getTopProductos(10, $fechaInicio, $fechaFin);

        // 3. Pedidos por estado
        $pedidosPorEstado = $this->getPedidosPorEstado();

        // 4. Ventas por día en el período
        $ventasPorDia = $this->getVentasPorDia($fechaInicio, $fechaFin);

        // 5. Productos con stock bajo
        $productosStockBajo = Product::where('stock', '<=', 'min_stock')->get();

        $ventasPorCategoria = $this->getVentasPorCategoria($fechaInicio, $fechaFin);
        $categoriasIds = $ventasPorCategoria->pluck('category_id');

        $categorias = Category::whereIn('id', $categoriasIds)->get()->keyBy('id');

        $ventasConNombres = $ventasPorCategoria->map(function($item) use ($categorias) {
            $categoryName = isset($categorias[$item->category_id]) ? $categorias[$item->category_id]->name : 'Desconocido';
            return [
                'category_name' => $categoryName,
                'total' => $item->total,
            ];
        });

        $ingresosDiarios = $this->getIngresosDiarios($fechaInicio, $fechaFin);


        return view('Admin.admin-stats', compact(
            'totalVentas',
            'totalGanancias',
            'topProductos',
            'pedidosPorEstado',
            'ventasPorDia',
            'productosStockBajo',
            'ventasPorCategoria',
            'ventasConNombres',

            'ingresosDiarios'
        ));
    }

    protected function getTotalVentas($start, $end)
    {
        return Order::whereBetween('created_at', [$start, $end])->sum('total');
    }

    protected function getTotalGanancias($start, $end)
    {
        return OrderDetail::whereHas('order', function ($query) use ($start, $end) {
            $query->whereBetween('created_at', [$start, $end]);
        })->sum('total_price');
    }

    protected function getTopProductos($limit, $start, $end)
    {
        return OrderDetail::select('product_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('product_id')
            ->orderBy('total_quantity', 'desc')
            ->whereHas('order', function ($query) use ($start, $end) {
                $query->whereBetween('created_at', [$start, $end]);
            })
            ->with('product')
            ->limit($limit)
            ->get();
    }

    protected function getPedidosPorEstado()
    {
        return Order::select('status_id', DB::raw('count(*) as total'))
            ->groupBy('status_id')
            ->with('status')
            ->get();
    }

    protected function getVentasPorDia($start, $end)
    {
        return Order::select(DB::raw('DATE(created_at) as dia'), DB::raw('SUM(total) as total_dia'))
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('dia')
            ->orderBy('dia')
            ->get();
    }

    public function getVentasPorCategoria($start, $end)
    {
        return OrderDetail::select('products.category_id', DB::raw('SUM(order_details.total_price) as total'))
            ->join('products', 'order_details.product_id', '=', 'products.id')
            ->whereBetween('order_details.created_at', [$start, $end])
            ->groupBy('products.category_id')
            ->get();
    }



    public function getIngresosDiarios($start, $end)
    {
        return Order::select(DB::raw('DATE(created_at) as dia'), DB::raw('SUM(total) as total_dia'))
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('dia')
            ->orderBy('dia')
            ->get();
    }
}
