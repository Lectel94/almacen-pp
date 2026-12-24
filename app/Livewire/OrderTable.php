<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Product;
use App\Models\Status;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Log;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class OrderTable extends PowerGridComponent
{
    public string $tableName = 'order-table-iedwmg-table';
    public int $id_dell=0;
    public  $id_order_status=null;
    public  $id_status=null;

    public string $sortField = 'id';

      public string $sortDirection = 'desc';

    public function setUp(): array
    {
        $this->showCheckBox();

        return [
            PowerGrid::header()
                ->showSearchInput(),
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
        ];
    }

    public function datasource(): Builder
{
    $query = Order::query()
        ->leftJoin('users', 'orders.user_id', '=', 'users.id')
        ->leftJoin('statuses', 'orders.status_id', '=', 'statuses.id')
        ->select('orders.*',
            'users.name as user_name',
            'statuses.description as status_name',
        );

    $authUser = auth()->user();

    // Vendedor restringido: solo órdenes de sus clientes asignados
    if ($authUser->isRestrictedVendedor()) {
        $clientIdsSubquery = User::query()
            ->select('id')
            ->where('vendedor_id', $authUser->id)
            ->whereHas('roles', fn ($r) => $r->whereIn('name', \App\Models\User::CLIENT_ROLES));

        $query->whereIn('orders.user_id', $clientIdsSubquery);
    }

    return $query;
}

    private function vendedorOwnsOrder(Order $order): bool
    {
        $cliente = User::find($order->user_id);
        return $cliente && $cliente->vendedor_id === auth()->id();
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        $options=Status::all();
        return PowerGrid::fields()
            ->add('id')
            ->add('number')
            ->add('created_at')
            ->add('updated_at')

            ->add('created_at_formatted', fn ($dish) => Carbon::parse($dish->created_at)->format('Y-m-d'))


            ->add('user_id', fn ($p) => intval($p->user_id))
            ->add('user_name')

            ->add('status_id', fn ($dish) => intval($dish->status_id))
            ->add('status_name', function ($dish) use ($options) {
                if (is_null($dish->status_id)) {

                }

                return Blade::render('<x-select-status type="occurrence" :options=$options  :dishId=$dishId  :selected=$selected/>', ['options' => $options, 'dishId' => intval($dish->id), 'selected' => intval($dish->status_id)]);
            })
            ->add('total')


            ->add('details', function ($dish)  {
                return Blade::render('<x-order-details type="occurrence"   :order=$order/>', [ 'order' => $dish]);
            });
    }

    public function columns(): array
    {
        return [
            Column::action(__('store.acciones')),

            Column::make(__('store.number'), 'number','number')
                ->sortable()
                ->searchable()
                ->visibleInExport(true),
            Column::make(__('store.user'), 'user_name', 'user_id')->sortable()->searchable()->visibleInExport(true),

            Column::make(__('store.status'), 'status_name', 'status_id' )->searchable()->sortable()->visibleInExport(true),

            Column::make(__('store.total'), 'total', )->sortable()->visibleInExport(true)->withSum('Total', header: true, footer: true),
            Column::make(__('store.detalles'), 'details'),
            Column::make(__('store.creado'), 'created_at_formatted','created_at')
                ->sortable()
                ->searchable(),


        ];
    }

    public function filters(): array
    {
        return [
            Filter::inputText('number', 'orders.number')->placeholder('Order number'),

            Filter::select('user_name', 'user_id')
                ->dataSource(User::all())
                ->optionLabel('name')
                ->optionValue('id'),

                Filter::select('status_name', 'status_id')
                ->dataSource(Status::all())
                ->optionLabel('description')
                ->optionValue('id'),

                Filter::number('total', 'total')
                ->thousands('.')
                ->decimal(',')
                ->placeholder('lowest', 'highest'),


           Filter::datepicker('created_at_formatted')
    ->builder(function ($builder, $value) {
        if (empty($value)) {
            return $builder;
        }

        try {


            $startUtc =Carbon::parse($value['start']);
            $endUtc   = Carbon::parse($value['end']);


            // Aplicar el filtro como rango en UTC




            return $builder->whereBetween('orders.created_at', [$startUtc, $endUtc]);

        } catch (\Exception $e) {
            Log::error('Error parsing date in filter:', [
                'value' => $value,
                'error' => $e->getMessage()
            ]);
            return $builder;
        }
    }),



        ];
    }

     #[\Livewire\Attributes\On('status_cancel')]
    public function status_cancel()
    {

        $order = Order::find($this->id_order_status);
        if (
            auth()->user()->isRestrictedVendedor()
            && $order
            && !$this->vendedorOwnsOrder($order)
        ) {
            $this->dispatch('swal', [
                'title' => __('No tienes permiso sobre esta orden'),
                'icon' => 'error',
                'timer' => 4000,
            ]);
            return;
        }
        $order = Order::with(['orderDetails.product', 'user'])->find($this->id_order_status);
        $status = Status::find($this->id_status);
        $auditService = new AuditService();

        if (!$order || !$status) {
            $this->handleStatusChangeError($auditService, $order, $status);
            return;
        }

        try {
            $oldStatus = Status::find($order->status_id);
            $restoredItems = [];
            $stockRestored = false;

            if ($status->description == 'Cancelled') {
                if (!$order->stock_devuelto) {
                    $restoredItems = $this->restoreStockForCancellation($order);
                    $stockRestored = !empty($restoredItems);
                }

                // Registrar cancelación de orden
                $auditService->logOrderCancellation(
                    order: $order,
                    oldStatus: $oldStatus,
                    stockRestored: $stockRestored,
                    restoredItems: $restoredItems,
                    description: "Orden #{$order->number} cancelada y stock restaurado"
                );

                // Registrar cambio de estado
                $auditService->logOrderStatusChange(
                    order: $order,
                    oldStatus: $oldStatus,
                    newStatus: $status,
                    description: "Orden #{$order->number} cancelada",
                    stockRestored: $stockRestored
                );


            } else {
                // Registrar cambio de estado normal
                $auditService->logOrderStatusChange(
                    order: $order,
                    oldStatus: $oldStatus,
                    newStatus: $status,
                    description: "Estado de orden #{$order->number} actualizado"
                );
            }

            // Actualizar la orden
            $order->stock_devuelto = $order->stock_devuelto || $stockRestored;
            $order->status_id = $status->id;
            $order->save();

            $this->dispatch('swal', [
                'title' => __('store.status_cambiado'),
                'icon' => 'success',
                'timer' => 3000,
            ]);

        } catch (\Exception $e) {
            $this->handleStatusChangeError($auditService, $order, $status, $e);
        }
    }

    private function restoreStockForCancellation($order)
    {
        $restoredItems = [];

        foreach ($order->orderDetails as $detail) {
            $p = Product::find($detail->product_id);
            if ($p) {
                $oldStock = $p->stock;
                $p->updateStock($detail->quantity, 'devolucion', 'Orden: '.$order->number. ' Usuario: '.$order->user->name);

                $restoredItems[] = [
                    'product_id' => $p->id,
                    'product_name' => $p->name,
                    'quantity_restored' => $detail->quantity,
                    'old_stock' => $oldStock,
                    'new_stock' => $p->stock,
                    'order_detail_id' => $detail->id
                ];
            }
        }

        return $restoredItems;
    }

    private function handleStatusChangeError($auditService, $order, $status, $exception = null)
    {
        $errorMessage = $exception ? $exception->getMessage() : 'Orden o estado no encontrado';

        $auditService->logAction(
            action: 'ORDER_STATUS_CHANGE_FAILED',
            description: "Error al cambiar estado de orden: " . $errorMessage,
            oldValues: [
                'attempted_order_id' => $this->id_order_status,
                'attempted_status_id' => $this->id_status,
                'order_exists' => !is_null($order),
                'status_exists' => !is_null($status),
                'error' => $errorMessage
            ],
            newValues: [
                'status' => 'change_failed',
                'error_time' => now()->toDateTimeString()
            ]
        );

        $this->dispatch('swal', [
            'title' => $exception ? __('store.error_al_cambiar_status') . $errorMessage : __('store.noencontrado'),
            'icon' => 'error',
            'timer' => 5000,
        ]);
    }

     #[\Livewire\Attributes\On('roleChanged')]
    public function statusChanged($statusId, $idorder): void
    {
        $order = Order::find($idorder);
        if (
            auth()->user()->isRestrictedVendedor()
            && $order
            && !$this->vendedorOwnsOrder($order)
        ) {
            $this->dispatch('swal', [
                'title' => __('No tienes permiso sobre esta orden'),
                'icon' => 'error',
                'timer' => 4000,
            ]);
            return;
        }

        $this->id_order_status = $idorder;
        $this->id_status = $statusId;

        $status = Status::find($statusId);
        $order = Order::with(['orderDetails.product', 'user'])->find($idorder);
        $auditService = new AuditService();

        if (!$idorder || !$order) {
            $this->handleStatusChangedError($auditService, $idorder, $statusId, 'Orden no encontrada');
            return;
        }

        if (!$status) {
            $this->handleStatusChangedError($auditService, $idorder, $statusId, 'Estado no encontrado');
            return;
        }

        try {
            $oldStatus = Status::find($order->status_id);

            if ($status->description == 'Cancelled') {
                $this->dispatch('verif_swal_cancelar', [
                    'id_order' => $this->id_order_status,
                ]);

                // Auditoría para solicitud de cancelación
                $auditService->logAction(
                    action: 'ORDER_CANCELLATION_REQUESTED',
                    model: $order,
                    description: "Solicitud de cancelación para orden #{$order->number}",
                    oldValues: [
                        'current_status' => $oldStatus->description ?? 'N/A',
                        'requested_status' => 'Cancelled'
                    ],
                    newValues: [
                        'requested_by' => Auth::user()->name,
                        'request_time' => now()->toDateTimeString(),
                        'requires_confirmation' => true
                    ]
                );
            } else {
                // Cambio de estado normal
                $order->status_id = $status->id;
                $order->save();

                // Registrar cambio de estado
                $auditService->logOrderStatusChange(
                    order: $order,
                    oldStatus: $oldStatus,
                    newStatus: $status,
                    description: "Estado de orden #{$order->number} cambiado a '{$status->description}'"
                );

                $this->dispatch('swal', [
                    'title' => __('store.status_cambiado'),
                    'icon' => 'success',
                    'timer' => 3000,
                ]);
            }

        } catch (\Exception $e) {
            $this->handleStatusChangedError($auditService, $idorder, $statusId, $e->getMessage());
        }
    }

    private function handleStatusChangedError($auditService, $orderId, $statusId, $errorMessage)
    {
        $auditService->logAction(
            action: 'ORDER_STATUS_CHANGE_FAILED',
            description: "Error en cambio de estado: " . $errorMessage,
            oldValues: [
                'order_id' => $orderId,
                'status_id' => $statusId,
                'error' => $errorMessage
            ],
            newValues: [
                'status' => 'change_failed',
                'error_time' => now()->toDateTimeString()
            ]
        );

        $this->dispatch('swal', [
            'title' => __('store.noencontrado'),
            'icon' => 'warning',
            'timer' => 3000,
        ]);
    }

    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {

        $this->js('alert('.$rowId.')');
    }



    #[\Livewire\Attributes\On('dell')]
    public function dell(): void
    {
        if ($this->id_dell != 0) {
            $order = Order::with(['orderDetails.product', 'user', 'invoice'])->find($this->id_dell);
            if ($order) {
                $auditService = new AuditService();
                $restoredItems = [];
                $stockRestored = false;

                try {
                    if (!$order->stock_devuelto) {
                        // Restaurar stock y registrar los cambios
                        foreach ($order->orderDetails as $detail) {
                            $p = Product::find($detail->product_id);
                            if ($p) {
                                $oldStock = $p->stock;
                                // Incrementa el stock del producto con la cantidad en la orden
                                $p->updateStock($detail->quantity, 'devolucion', 'Orden: '.$order->number. ' Usuario: '.$order->user->name);

                                // Registrar item restaurado para auditoría
                                $restoredItems[] = [
                                    'product_id' => $p->id,
                                    'product_name' => $p->name,
                                    'quantity_restored' => $detail->quantity,
                                    'old_stock' => $oldStock,
                                    'new_stock' => $p->stock,
                                    'order_detail_id' => $detail->id
                                ];
                            }
                        }
                        $stockRestored = true;
                        $order->stock_devuelto = true;
                        $order->save();


                    }

                    // Auditoría de eliminación de orden
                    $auditService->logOrderDeletion(
                        order: $order,
                        description: "Orden #{$order->number} eliminada del sistema",
                        stockRestored: $stockRestored
                    );

                    // Eliminar la orden después de capturar todos los datos
                    $order->delete();

                    $this->dispatch('swal', [
                        'title' => __('store.eliminado'),
                        'icon' => 'success',
                        'timer' => 3000,
                    ]);
                    $this->resetPage();

                } catch (\Exception $e) {
                    // Auditoría de error en eliminación
                    $auditService->logAction(
                        action: 'ORDER_DELETION_FAILED',
                        model: $order,
                        description: "Error al eliminar orden #{$order->number}: " . $e->getMessage(),
                        oldValues: [
                            'order_info' => [
                                'id' => $order->id,
                                'number' => $order->number,
                                'stock_devuelto' => $order->stock_devuelto
                            ],
                            'error' => $e->getMessage()
                        ],
                        newValues: [
                            'status' => 'deletion_failed',
                            'error_time' => now()->toDateTimeString(),
                            'stock_restored' => $stockRestored
                        ]
                    );

                    $this->dispatch('swal', [
                        'title' => __('store.error_al_eliminar') . $e->getMessage(),
                        'icon' => 'error',
                        'timer' => 5000,
                    ]);
                }
            } else {
                // Auditoría para orden no encontrada
                $auditService = new AuditService();
                $auditService->logAction(
                    action: 'ORDER_DELETION_ATTEMPT_FAILED',
                    description: "Intento de eliminar orden con ID {$this->id_dell} que no existe",
                    oldValues: [
                        'attempted_order_id' => $this->id_dell,
                        'attempted_by' => Auth::user()->name
                    ],
                    newValues: [
                        'status' => 'order_not_found',
                        'attempt_time' => now()->toDateTimeString()
                    ]
                );

                $this->dispatch('swal', [
                    'title' => __('store.noencontrado'),
                    'icon' => 'warning',
                    'timer' => 3000,
                ]);
            }
        } else {
            $this->dispatch('swal', [
                'title' => __('store.noencontrado'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);
        }
    }


    #[\Livewire\Attributes\On('verif_dell')]
    public function verif_dell($rowId): void
    {
        // Vendedor restringido no puede eliminar
        if (auth()->user()->isRestrictedVendedor()) {
            $this->dispatch('swal', [
                'title' => __('No autorizado'),
                'icon' => 'error',
                'timer' => 3000,
            ]);
            return;
        }

        $this->id_dell = $rowId;
        $order = Order::find($rowId);
        if ($order) {
            $this->dispatch('verif_swal', ['id_dell' => $rowId]);
        } else {
            $this->dispatch('swal', [
                'title' => __('store.noencontrado'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);
        }
    }

    #[\Livewire\Attributes\On('editar_orden')]
    public function editar_orden($orderId)
    {
        $order = Order::find($orderId);
        if (!$order) {
            session()->flash('error', __('store.orden_no_encontrada'));
            return;
        }

        $authUser = auth()->user();

        // Vendedor restringido solo puede editar órdenes de sus clientes
        if ($authUser->isRestrictedVendedor() && !$this->vendedorOwnsOrder($order)) {
            $this->dispatch('swal', [
                'title' => __('No tienes permiso para editar esta orden'),
                'icon' => 'error',
                'timer' => 4000,
            ]);
            return;
        }

        session([
            'cart' => $order->orderDetails->toArray(),
            'order_id' => $order->id,
            'order_number' => $order->number,
            'user_id' => $order->user_id,
        ]);

        return redirect()->route('admin-edit-order');
    }

    public function actions(Order $row): array
    {
        $authUser = auth()->user();
        $isRestricted = $authUser->isRestrictedVendedor();

        $buttons = [];

        // Reposiciones: visible para todos los que ven la orden
        $buttons[] = Button::add('replacements')
            ->slot('<a title="'.__('store.repo_manag').'" href='.route('order_replacements', $row->id).' class="text-blue-500"><i class="fas fa-recycle"></i></a>')
            ->id()
            ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700');

        // Editar: Admin, Almacen o Vendedor dueño del cliente
        if (!$isRestricted || $this->vendedorOwnsOrder($row)) {
            $buttons[] = Button::add('edit')
                ->slot('<i class="fas fa-pencil-alt"></i>')
                ->id()
                ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
                ->dispatch('editar_orden', ['orderId' => $row->id]);
        }

        // Eliminar: SOLO Admin / Almacen
        if (!$isRestricted) {
            $buttons[] = Button::add('dell')
                ->slot('<i class="fas fa-trash"></i>')
                ->id()
                ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
                ->dispatch('verif_dell', ['rowId' => $row->id]);
        }

        return $buttons;
    }

    /*
    public function actionRules($row): array
    {
       return [
            // Hide button edit for ID 1
            Rule::button('edit')
                ->when(fn($row) => $row->id === 1)
                ->hide(),
        ];
    }
    */
}
