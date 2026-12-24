<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class VendedorSalesModal extends Component
{
    public bool $isOpen = false;
    public string $startDate = '';
    public string $endDate = '';

    public const SALARY_RATE = 0.03;

    public ?int $filterVendedorId = null;

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate   = now()->endOfMonth()->format('Y-m-d');
    }

    #[On('open-vendedor-sales-modal')]
    public function open(): void
    {
        if (!auth()->user()->hasRole('Admin')) {
            return;
        }

        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate   = now()->endOfMonth()->format('Y-m-d');
        $this->filterVendedorId = null;   // ← resetear filtro
        $this->isOpen = true;
    }

    public function clearVendedorFilter(): void
    {
        $this->filterVendedorId = null;
    }

    public function close(): void
    {
        $this->isOpen = false;
    }

    public function resetToCurrentMonth(): void
    {
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate   = now()->endOfMonth()->format('Y-m-d');
    }

    public function getReportProperty()
    {
        // Validación de fechas
        try {
            $start = Carbon::parse($this->startDate)->startOfDay();
            $end   = Carbon::parse($this->endDate)->endOfDay();
        } catch (\Exception $e) {
            return [
                'vendedores' => collect(),
                'totals' => ['ventas' => 0, 'salario' => 0],
                'start' => null,
                'end' => null,
                'error' => 'Fechas inválidas',
            ];
        }

        if ($end->lessThan($start)) {
            return [
                'vendedores' => collect(),
                'totals' => ['ventas' => 0, 'salario' => 0],
                'start' => $start,
                'end' => $end,
                'error' => 'La fecha final no puede ser anterior a la inicial',
            ];
        }

        // Ventas agregadas por vendedor
        $ventasPorVendedor = DB::table('orders')
            ->join('users as clientes', 'orders.user_id', '=', 'clientes.id')
            ->leftJoin('statuses', 'orders.status_id', '=', 'statuses.id')
            ->whereBetween('orders.created_at', [$start, $end])
            ->where(function ($q) {
                $q->whereNull('statuses.id')
                ->orWhere('statuses.description', '!=', 'Cancelled');
            })
            ->whereNotNull('clientes.vendedor_id')
            ->select('clientes.vendedor_id', DB::raw('SUM(orders.total) as total'))
            ->groupBy('clientes.vendedor_id')
            ->pluck('total', 'vendedor_id');


        // Total de órdenes (todas, incluidas canceladas) por vendedor
        $totalOrdenesPorVendedor = DB::table('orders')
            ->join('users as clientes', 'orders.user_id', '=', 'clientes.id')
            ->whereBetween('orders.created_at', [$start, $end])
            ->whereNotNull('clientes.vendedor_id')
            ->select('clientes.vendedor_id', DB::raw('COUNT(*) as total'))
            ->groupBy('clientes.vendedor_id')
            ->pluck('total', 'vendedor_id');

        // Órdenes canceladas: número de orden por vendedor
        $canceladasPorVendedor = DB::table('orders')
            ->join('users as clientes', 'orders.user_id', '=', 'clientes.id')
            ->join('statuses', 'orders.status_id', '=', 'statuses.id')
            ->whereBetween('orders.created_at', [$start, $end])
            ->where('statuses.description', 'Cancelled')
            ->whereNotNull('clientes.vendedor_id')
            ->select('clientes.vendedor_id', 'orders.number')
            ->orderBy('orders.number')
            ->get()
            ->groupBy('vendedor_id')
            ->map(fn ($items) => $items->pluck('number')->filter()->values()->toArray());

        $vendedoresQuery = User::whereHas('roles', fn ($q) => $q->where('name', 'Vendedor'))
            ->withCount('clientes');

        // Aplicar filtro por vendedor específico
        if ($this->filterVendedorId) {
            $vendedoresQuery->where('id', $this->filterVendedorId);
        }

        $vendedores = $vendedoresQuery
            ->orderBy('name')
            ->get()
            ->map(function ($v) use ($ventasPorVendedor, $totalOrdenesPorVendedor, $canceladasPorVendedor) {
                $ventas = (float) ($ventasPorVendedor[$v->id] ?? 0);
                return [
                    'id' => $v->id,
                    'name' => $v->name,
                    'email' => $v->email,
                    'clientes_count' => $v->clientes_count,
                    'orders_count' => (int) ($totalOrdenesPorVendedor[$v->id] ?? 0),
                    'cancelled_orders' => $canceladasPorVendedor[$v->id] ?? [],
                    'ventas' => $ventas,
                    'salario' => $ventas * self::SALARY_RATE,
                ];
            });

        $totalVentas = $vendedores->sum('ventas');

        return [
            'vendedores' => $vendedores,
            'totals' => [
                'ventas' => $totalVentas,
                'salario' => $totalVentas * self::SALARY_RATE,
            ],
            'start' => $start,
            'end' => $end,
            'error' => null,
        ];
    }
    public function render()
    {
        return view('livewire.vendedor-sales-modal', [
            'report' => $this->isOpen ? $this->getReportProperty() : null,
        ]);
    }

    public function getVendedoresOptionsProperty()
    {
        return User::whereHas('roles', fn ($q) => $q->where('name', 'Vendedor'))
            ->orderBy('name')
            ->get(['id', 'name']);
    }
}
