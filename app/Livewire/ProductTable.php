<?php
// app/Livewire/ProductTable.php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Vendor;
use App\Models\Warehouse;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Blade;
use Livewire\Attributes\On;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\Traits\WithExport;
use PowerComponents\LivewirePowerGrid\Components\SetUp\Exportable;
use PowerComponents\LivewirePowerGrid\Facades\Rule;

final class ProductTable extends PowerGridComponent
{
    public string $tableName = 'product-table-24zj6z-table';

    use WithExport;

    public int $categoryId = 0;
    public int $warehouseId = 0;
    public int $variantId = 0;
    public int $vendorId = 0;

    public int $id_dell = 0;
    public $open = false;

    /** Margen por defecto (fracción 0.15 = 15%) */
    const DEFAULT_MARGIN = 0.15;

    protected $listeners = [
        'productCreated' => 'refreshProducts',
        'productAdded' => '$refresh',
        'productEdited' => '$refresh'
    ];

    #[On('productCreated')]
    public function refreshProducts()
    {
        $this->render();
    }

    public function boot(): void
    {
        config(['livewire-powergrid.filter' => 'inline']);
    }

    public function setUp(): array
    {
        $this->showCheckBox();

        return [
            PowerGrid::header()
                ->showToggleColumns()
                ->showSearchInput(),
            PowerGrid::footer()
                ->showPerPage()
                ->showRecordCount(),
            PowerGrid::exportable(fileName: 'my-export-file')
                ->type(Exportable::TYPE_XLS, Exportable::TYPE_CSV)
                ->csvSeparator(separator: '|'),
        ];
    }

    public function header(): array
    {
        return [];
    }

    public function datasource(): Builder
    {
        $thirtyDaysAgo = Carbon::now()->subDays(30)->format('Y-m-d H:i:s');

        return Product::query()
            ->leftJoin('warehouses', 'products.warehouse_id', '=', 'warehouses.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->leftJoin('vendors', 'products.vendor_id', '=', 'vendors.id')
            ->leftJoin('variants', 'products.variant_id', '=', 'variants.id')
            ->select(
                'products.*',
                'warehouses.name as warehouse_name',
                'categories.name as category_name',
                'vendors.name as vendor_name',
                'variants.name as variant_name'
            )
            ->selectRaw('CASE WHEN products.created_at >= ? THEN 1 ELSE 0 END as is_new', [$thirtyDaysAgo])
            ->selectRaw('DATEDIFF(NOW(), products.created_at) as days_since_creation');
    }

    public function relationSearch(): array
    {
        return [
            'category' => ['name'],
        ];
    }

    public function fields(): PowerGridFields
    {
        $options = $this->categorySelectOptions();

        return PowerGrid::fields()
            ->add('name')
            ->add('description')
            ->add('id')
            ->add('active')
            ->add('active_label', fn($product) => $product->active ? 'Yes' : 'No')
            ->add('created_at')
            ->add('is_new', function ($product) {
                return $product->is_new ? 'Yes' : 'No';
            })
            ->add('is_new_badge', function ($product) {
                return $product->is_new
                    ? '<span class="px-2 py-1 text-xs font-semibold text-white bg-green-500 rounded-full">New</span>'
                    : '<span class="px-2 py-1 text-xs font-semibold text-gray-600 bg-gray-200 rounded-full">Old</span>';
            })
            ->add('days_since_creation', function ($product) {
                return $product->days_since_creation;
            })
            ->add('warehouse_id', fn($p) => intval($p->warehouse_id))
            ->add('warehouse_name')
            ->add('category_id', fn($p) => intval($p->category_id))
            ->add('category_name', function ($dish) use ($options) {
                return Blade::render(
                    '<x-select-category type="occurrence" :options=$options :dishId=$dishId :selected=$selected/>',
                    ['options' => $options, 'dishId' => intval($dish->id), 'selected' => intval($dish->category_id)]
                );
            })
            ->add('vendor_id', fn($p) => intval($p->vendor_id))
            ->add('vendor_name')
            ->add('variant_id', fn($p) => intval($p->variant_id))
            ->add('variant_name')
            ->add('sku')
            ->add('barcode')
            ->add('stock')
            ->add('min_stock')
            ->add('list_price')
            ->add('list_price_cat2', fn($p) => $p->list_price > 0 ? number_format($p->list_price / 0.9, 2, '.', '') : '0.00')
            ->add('list_price_cat3', fn($p) => $p->list_price > 0 ? number_format($p->list_price / 0.85, 2, '.', '') : '0.00')
            ->add('list_price_cat4', fn($p) => $p->list_price > 0 ? number_format($p->list_price / 0.8, 2, '.', '') : '0.00')
            ->add('cost_unit')
            ->add('total_value')
            ->add('potencial_revenue')
            ->add('potencial_profit')

            // Margen editable (valor numérico)
            ->add('profit_margin', function ($p) {
                return number_format((float) ($p->profit_margin ?? 0), 2, '.', '');
            })

            // Badge visual
            ->add('profit_margin_badge', function ($p) {
                $margin = (float) ($p->profit_margin ?? 0);
                $color = $margin < 0 ? 'bg-red-100 text-red-800'
                    : ($margin < 10 ? 'bg-orange-100 text-orange-800'
                    : ($margin < 20 ? 'bg-yellow-100 text-yellow-800'
                    : 'bg-green-100 text-green-800'));
                return '<span class="px-2 py-1 text-xs font-semibold ' . $color . ' rounded-full">'
                    . number_format($margin, 1) . '%</span>';
            })

            ->add('markup');
    }

    public function categorySelectOptions(): \Illuminate\Support\Collection
    {
        return Category::orderBy('id', 'desc')
            ->get(['id', 'name'])
            ->mapWithKeys(fn($item) => [
                $item->id => match (strtolower($item->name)) {
                    default => $item->name,
                },
            ]);
    }

    #[On('categoryChanged')]
    public function categoryChanged($categoryId, $idproduct): void
    {
        $product = Product::find($idproduct);
        $category = Category::find($categoryId);

        if (!$product) {
            $this->dispatch('swal', [
                'title' => __('store.product-noencontrado'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);
            return;
        }

        if (!$category) {
            $this->dispatch('swal', [
                'title' => __('store.category-noencontrado'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);
            return;
        }

        $product->category_id = $category->id;
        $product->save();

        $this->dispatch('swal', [
            'title' => __('store.category_asignado'),
            'icon' => 'success',
            'timer' => 3000,
        ]);
    }

    public function columns(): array
    {
        return [
            Column::action(__('store.acciones')),
            Column::make(__('Id'), 'id')->sortable()->searchable()->visibleInExport(true),

            Column::add()
                ->title(__('store.new_product'))
                ->field('is_new_badge', 'is_new')
                ->sortable()
                ->visibleInExport(false),

            Column::add()
                ->title(__('store.new_product'))
                ->field('is_new')
                ->sortable()
                ->searchable()
                ->visibleInExport(true)
                ->hidden(),

            Column::add()
                ->title(__('store.days_since_creation'))
                ->field('days_since_creation')
                ->sortable()
                ->visibleInExport(true)
                ->hidden(),

            Column::add()
                ->title(__('store.active'))
                ->field('active')
                ->toggleable(hasPermission: !auth()->user()->hasRole('Almacen'), trueLabel: 'Yes', falseLabel: 'No')
                ->sortable(),

            Column::make(__('store.name'), 'name')->sortable()->searchable()
                ->editOnClick(hasPermission: !auth()->user()->hasRole('Almacen'))->visibleInExport(true),
            Column::make(__('store.description'), 'description')->sortable()->searchable()
                ->editOnClick(hasPermission: !auth()->user()->hasRole('Almacen'))->visibleInExport(true),
            Column::make(__('store.in_stock'), 'stock')->sortable()->searchable()
                ->editOnClick(hasPermission: !auth()->user()->hasRole('Almacen'))->visibleInExport(true),
            Column::make(__('store.alert_stock'), 'min_stock')->sortable()->searchable()
                ->editOnClick(hasPermission: true)->visibleInExport(true),

            Column::make(__('store.variant'), 'variant_name', 'variant_id')->sortable()->visibleInExport(true),
            Column::make(__('store.warehouse'), 'warehouse_name', 'warehouse_id')->sortable()->visibleInExport(true),
            Column::make(__('store.category'), 'category_name', 'category_id')->sortable()->visibleInExport(true),
            Column::make(__('store.vendor'), 'vendor_name', 'vendor_id')->sortable()->visibleInExport(true),
            Column::make('SKU', 'sku')->sortable()->searchable()->visibleInExport(true),
            // Cámbiala por esta:
Column::make('Barcode', 'barcode')->sortable()->searchable()
    ->editOnClick(hasPermission: !auth()->user()->hasRole('Almacen'))
    ->visibleInExport(true),

            // Costo editable
            Column::make(__('store.cost_unit'), 'cost_unit')->sortable()->searchable()
                ->editOnClick(hasPermission: !auth()->user()->hasRole('Almacen'))->visibleInExport(true),

            // Margen editable
            Column::make(__('store.profit_margin'), 'profit_margin')->sortable()->searchable()
                ->editOnClick(hasPermission: !auth()->user()->hasRole('Almacen'))->visibleInExport(true),

            // Precio solo lectura
            Column::make(__('store.list_price'), 'list_price')->sortable()->searchable()->visibleInExport(true),

            Column::make(__('store.price_cat2'), 'list_price_cat2'),
            Column::make(__('store.price_cat3'), 'list_price_cat3'),
            Column::make(__('store.price_cat4'), 'list_price_cat4'),

            // Badge visual del margen
            Column::add()
                ->title(__('store.profit_margin') . ' (visual)')
                ->field('profit_margin_badge', 'profit_margin')
                ->sortable()
                ->visibleInExport(false),

            Column::make(__('store.total_value'), 'total_value')->sortable()->searchable()->visibleInExport(true),
            Column::make(__('store.potencial_rev'), 'potencial_revenue')->sortable()->searchable()->visibleInExport(true),
            Column::make(__('store.potencial_profit'), 'potencial_profit')->sortable()->searchable()->visibleInExport(true),
            Column::make(__('store.markup'), 'markup')->sortable()->searchable()->visibleInExport(true),
        ];
    }

    public function filters(): array
    {
        return [
            Filter::boolean('active', 'active')->label('Active', 'Not active'),
            Filter::inputText('name', 'products.name')->placeholder('Product Name'),
            Filter::inputText('description', 'products.description')->placeholder('Product description'),
            Filter::inputText('sku', 'sku')->placeholder('Product SKU'),
            Filter::inputText('barcode', 'barcode')->placeholder('Product Barcode'),

            Filter::select('category_name', 'category_id')
                ->dataSource(Category::all())->optionLabel('name')->optionValue('id'),

            Filter::number('stock', 'stock')->thousands('.')->decimal(',')->placeholder('lowest', 'highest'),
            Filter::number('min_stock', 'min_stock')->thousands('.')->decimal(',')->placeholder('lowest', 'highest'),

            Filter::select('warehouse_name', 'warehouse_id')
                ->dataSource(Warehouse::all())->optionLabel('name')->optionValue('id'),

            Filter::select('vendor_name', 'vendor_id')
                ->dataSource(Vendor::all())->optionLabel('name')->optionValue('id'),

            Filter::select('variant_name', 'variant_id')
                ->dataSource(Variant::all())->optionLabel('name')->optionValue('id'),

            Filter::number('list_price', 'list_price')->thousands('.')->decimal(',')->placeholder('lowest', 'highest'),
            Filter::number('total_value', 'total_value')->thousands('.')->decimal(',')->placeholder('lowest', 'highest'),
            Filter::number('cost_unit', 'cost_unit')->thousands('.')->decimal(',')->placeholder('lowest', 'highest'),
            Filter::number('potencial_revenue', 'potencial_revenue')->thousands('.')->decimal(',')->placeholder('lowest', 'highest'),
            Filter::number('potencial_profit', 'potencial_profit')->thousands('.')->decimal(',')->placeholder('lowest', 'highest'),
            Filter::number('profit_margin', 'profit_margin')->thousands('.')->decimal(',')->placeholder('lowest', 'highest'),
            Filter::number('markup', 'markup')->thousands('.')->decimal(',')->placeholder('lowest', 'highest'),
        ];
    }

    #[On('bulkDelete')]
    public function handleBulkDelete()
    {
        $ids = $this->checkboxValues;

        if (!empty($ids)) {
            Product::whereIn('id', $ids)->delete();
            session()->flash('message', __('store.eliminados'));
            $this->dispatch('swal', [
                'title' => __('store.eliminados'),
                'icon' => 'success',
                'timer' => 3000,
            ]);
            $this->resetPage();
        } else {
            $this->dispatch('swal', [
                'title' => __('store.noencontrados'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);
            $this->resetPage();
        }
    }

    #[On('edit')]
    public function edit($rowId): void
    {
        $product = Product::find($rowId);

        if ($product) {
            $this->dispatch('edit-product', ['id' => $product->id]);
        } else {
            $this->dispatch('product-not-found');
        }
    }

    #[On('dell')]
    public function dell(): void
    {
        if ($this->id_dell != 0) {
            $p = Product::find($this->id_dell);
            if ($p) {
                $p->delete();
                $this->dispatch('swal', [
                    'title' => __('store.eliminado'),
                    'icon' => 'success',
                    'timer' => 3000,
                ]);
                $this->resetPage();
            } else {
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

    #[On('verif_dell')]
    public function verif_dell($rowId): void
    {
        $this->id_dell = $rowId;
        $p = Product::find($rowId);
        if ($p) {
            $this->dispatch('verif_swal', ['id_dell' => $rowId]);
        } else {
            $this->dispatch('swal', [
                'title' => __('product.noencontrado'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);
        }
    }

    #[On('history')]
    public function history($rowId): void
    {
        $p = Product::find($rowId);
        if ($p) {
            $history = $p->getHistoryWithOrderStatus();
            $this->dispatch('show_history', [
                'p' => $p,
                'history' => $history
            ]);
        } else {
            $this->dispatch('swal', [
                'title' => __('product.noencontrado'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);
        }
    }

    public function actions(Product $row): array
    {
        return [
            Button::add('history')
                ->slot('<i class="fas fa-history"></i>')
                ->id()
                ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
                ->dispatch('history', ['rowId' => $row->id]),
            Button::add('edit')
                ->slot('<i class="fas fa-pencil-alt"></i>')
                ->id()
                ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
                ->dispatch('edit', ['rowId' => $row->id]),
            Button::add('dell')
                ->slot('<i class="fas fa-trash"></i>')
                ->id()
                ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
                ->dispatch('verif_dell', ['rowId' => $row->id]),
        ];
    }

    public function actionRules($row): array
    {
        return [
            Rule::button('edit')
                ->when(fn($row) => auth()->user()->hasRole('Almacen'))
                ->hide(),
            Rule::button('dell')
                ->when(fn($row) => auth()->user()->hasRole('Almacen'))
                ->hide(),
        ];
    }

    // ============================================
    // EDICIÓN INLINE (costo, margen, stock)
    // ============================================

    /**
     * Edición inline desde la tabla.
     *
     * Casos:
     *  - stock         → updateStock() + refresca derivados
     *  - cost_unit     → recalcula precio manteniendo el margen
     *  - profit_margin → recalcula precio manteniendo el costo
     *  - otros         → actualización directa
     */
    public function onUpdatedEditable(string|int $id, string $field, string $value): void
    {
        // --- STOCK ---
        if ($field === 'stock') {
            $p = Product::find($id);
            if ($p) {
                $p->updateStock(
                    (int) $value,  // ✅ cast explícito a int
                    'ajuste',
                    'Stock editado directamente en el apartado Productos por usuario: ' . auth()->user()->name
                );
                $this->refreshDerivedFields($p);
            }
            return;
        }

        // --- COSTO ---
        if ($field === 'cost_unit') {
            $this->handleCostUpdate($id, $value);
            return;
        }

        // --- MARGEN ---
        if ($field === 'profit_margin') {
            $this->handleMarginUpdate($id, $value);
            return;
        }

        // --- OTROS CAMPOS ---
        Product::query()->where('id', $id)->update([$field => $value]);
    }

    /**
     * Recalcula precio manteniendo el margen actual al editar el COSTO
     */
    protected function handleCostUpdate(int|string $id, $rawValue): void
    {
        $product = Product::find($id);
        if (!$product) return;

        $newCost = $this->parseNumber($rawValue);

        if ($newCost < 0) {
            $this->dispatch('swal', [
                'title' => 'Costo inválido',
                'text' => 'El costo no puede ser negativo',
                'icon' => 'error',
                'timer' => 3000,
            ]);
            return;
        }

        // Margen actual (con sanity checks)
        $currentPrice = (float) $product->list_price;
        $currentCost  = (float) ($product->cost_unit ?? 0);
        $margin       = self::DEFAULT_MARGIN;

        if ($currentPrice > 0 && $currentCost >= 0 && $currentCost < $currentPrice) {
            $margin = ($currentPrice - $currentCost) / $currentPrice;
        }

        if ($margin <= 0 || $margin >= 1) {
            $margin = self::DEFAULT_MARGIN;
        }

        // Nuevo precio y métricas
        $newPrice  = $newCost > 0 ? round($newCost / (1 - $margin), 2) : 0;
        $newMarkup = ($newCost > 0 && $newPrice > 0)
            ? round((($newPrice - $newCost) / $newCost) * 100, 2)
            : 0;
        $newMargin = $newPrice > 0
            ? round((($newPrice - $newCost) / $newPrice) * 100, 2)
            : 0;

        // Guardar
        $product->update([
            'cost_unit'     => $newCost,
            'list_price'    => $newPrice,
            'markup'        => $newMarkup,
            'profit_margin' => $newMargin,
        ]);

        $this->refreshDerivedFields($product);

        $this->dispatch('swal', [
            'title' => '✅ Costo actualizado',
            'html' => "Costo: <strong>$" . number_format($newCost, 2) . "</strong><br>"
                . "Margen: <strong>" . number_format($newMargin, 2) . "%</strong><br>"
                . "Precio: <strong>$" . number_format($newPrice, 2) . "</strong>",
            'icon' => 'success',
            'timer' => 3500,
        ]);

        $this->dispatch('$refresh');
    }

    /**
     * Recalcula precio manteniendo el costo actual al editar el MARGEN
     */
    protected function handleMarginUpdate(int|string $id, $rawValue): void
    {
        $product = Product::find($id);
        if (!$product) return;

        $newMargin = $this->parseNumber($rawValue);

        // Validar margen
        if ($newMargin < 0 || $newMargin >= 100) {
            $this->dispatch('swal', [
                'title' => 'Margen inválido',
                'text' => 'El margen debe estar entre 0 y 99.99%',
                'icon' => 'error',
                'timer' => 3000,
            ]);
            return;
        }

        $cost = (float) ($product->cost_unit ?? 0);

        // ✅ Mensaje mejorado cuando cost_unit es 0 o NULL
        if ($cost <= 0) {
            $this->dispatch('swal', [
                'title' => '⚠️ No se puede recalcular',
                'html' => 'Este producto no tiene <strong>costo</strong> asignado.<br>'
                    . 'Edita primero el costo para poder calcular el precio.',
                'icon' => 'warning',
                'timer' => 4500,
            ]);
            return;
        }

        // Nuevo precio desde costo y margen
        $newPrice  = round($cost / (1 - ($newMargin / 100)), 2);
        $newMarkup = $cost > 0
            ? round((($newPrice - $cost) / $cost) * 100, 2)
            : 0;

        // Guardar
        $product->update([
            'list_price'    => $newPrice,
            'markup'        => $newMarkup,
            'profit_margin' => $newMargin,
        ]);

        $this->refreshDerivedFields($product);

        $this->dispatch('swal', [
            'title' => '✅ Margen actualizado',
            'html' => "Margen: <strong>" . number_format($newMargin, 2) . "%</strong><br>"
                . "Costo: <strong>$" . number_format($cost, 2) . "</strong><br>"
                . "Precio: <strong>$" . number_format($newPrice, 2) . "</strong>",
            'icon' => 'success',
            'timer' => 3500,
        ]);

        $this->dispatch('$refresh');
    }

    /**
     * Refresca campos derivados:
     * total_value       = stock × cost_unit
     * potencial_revenue = stock × list_price
     * potencial_profit  = potencial_revenue - total_value
     */
    protected function refreshDerivedFields(Product $product): void
    {
        $product->refresh();

        $stock = (float) ($product->stock ?? 0);
        $cost  = (float) ($product->cost_unit ?? 0);
        $price = (float) ($product->list_price ?? 0);

        $product->update([
            'total_value'       => round($stock * $cost, 2),
            'potencial_revenue' => round($stock * $price, 2),
            'potencial_profit'  => round(($stock * $price) - ($stock * $cost), 2),
        ]);
    }

    /**
     * Parsea un número que puede venir con coma decimal o formato de moneda
     */
    protected function parseNumber($raw): float
    {
        if (is_numeric($raw)) {
            return (float) $raw;
        }

        // Eliminar símbolos de moneda y espacios
        $clean = preg_replace('/[^\d.,\-]/', '', (string) $raw);

        // Si hay coma Y punto: coma = miles, punto = decimal
        if (strpos($clean, ',') !== false && strpos($clean, '.') !== false) {
            $clean = str_replace(',', '', $clean);
        }
        // Si solo hay coma: asumir decimal
        elseif (strpos($clean, ',') !== false) {
            $clean = str_replace(',', '.', $clean);
        }

        return (float) $clean;
    }

    public function onUpdatedToggleable($id, $field, $value): void
    {
        Product::query()->where('id', $id)->update([
            $field => $value,
        ]);
    }
}
