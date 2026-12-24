<?php

namespace App\Livewire;

use App\Models\Product;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\Traits\WithExport;
use PowerComponents\LivewirePowerGrid\Components\SetUp\Exportable;

final class AlertStockTable extends PowerGridComponent
{
    public string $tableName = 'alert-stock-table-q0mdfp-table';
    use WithExport;


    public string $sortField = 'updated_at';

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
                PowerGrid::exportable(fileName: 'my-export-file')

               ->type(Exportable::TYPE_XLS, Exportable::TYPE_CSV)
               ->csvSeparator(separator: '|')
        ];
    }

    public function datasource(): Builder
    {
        return Product::query()
            ->whereColumn('stock', '<=', 'min_stock')
            ->where('active', 1);
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('name')
            /* ->add('image_url')
            ->add('sku')
            ->add('barcode') */
            ->add('stock')
            ->add('min_stock')
            /* ->add('list_price')
            ->add('cost_unit')
            ->add('total_value')
            ->add('potencial_revenue')
            ->add('potencial_profit')
            ->add('profit_margin')
            ->add('markup')
            ->add('warehouse_id')
            ->add('category_id')
            ->add('variant_id')
            ->add('vendor_id') */
            ->add('updated_at')
            ->add('created_at');
    }

    public function columns(): array
    {
        return [
            /* Column::make('Id', 'id'), */
            Column::make(__('store.name'), 'name')
                ->sortable()
                ->searchable()->visibleInExport(true),

           /*  Column::make('Image url', 'image_url')
                ->sortable()
                ->searchable(),

            Column::make('Sku', 'sku')
                ->sortable()
                ->searchable(),

            Column::make('Barcode', 'barcode')
                ->sortable()
                ->searchable(), */

            Column::make(__('store.stock'), 'stock')
                ->sortable()
                ->searchable()
                ->editOnClick(hasPermission: !auth()->user()->hasRole('Almacen'))->visibleInExport(true),

            Column::make(__('store.min_stock'), 'min_stock')
                ->sortable()
                ->searchable()
                ->editOnClick(hasPermission: true)->visibleInExport(true),

            /* Column::make('List price', 'list_price')
                ->sortable()
                ->searchable(),

            Column::make('Cost unit', 'cost_unit')
                ->sortable()
                ->searchable(),

            Column::make('Total value', 'total_value')
                ->sortable()
                ->searchable(),

            Column::make('Potencial revenue', 'potencial_revenue')
                ->sortable()
                ->searchable(),

            Column::make('Potencial profit', 'potencial_profit')
                ->sortable()
                ->searchable(),

            Column::make('Profit margin', 'profit_margin')
                ->sortable()
                ->searchable(),

            Column::make('Markup', 'markup')
                ->sortable()
                ->searchable(),

            Column::make('Warehouse id', 'warehouse_id'),
            Column::make('Category id', 'category_id'),
            Column::make('Variant id', 'variant_id'),
            Column::make('Vendor id', 'vendor_id'),
            Column::make('Created at', 'created_at_formatted', 'created_at')
                ->sortable(), */

            Column::make(__('store.creado'), 'updated_at')
                ->sortable()
                ->searchable()->visibleInExport(true),

            /* Column::action('Action') */
        ];
    }

    public function filters(): array
    {
        return [
            Filter::inputText('name', 'products.name')->placeholder('Product Name'),

             Filter::number('stock', 'stock')
                ->thousands('.')
                ->decimal(',')
                ->placeholder('lowest', 'highest'),

                Filter::number('min_stock', 'min_stock')
                ->thousands('.')
                ->decimal(',')
                ->placeholder('lowest', 'highest'),
        ];
    }

    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {
        $this->js('alert('.$rowId.')');
    }

    public function onUpdatedEditable(string|int $id, string $field, string $value): void
    {
        Product::query()->find($id)->update([
            $field=>$value
        ]);
    }

    /* public function actions(Product $row): array
    {
        return [
            Button::add('edit')
                ->slot('Edit: '.$row->id)
                ->id()
                ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
                ->dispatch('edit', ['rowId' => $row->id])
        ];
    } */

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
