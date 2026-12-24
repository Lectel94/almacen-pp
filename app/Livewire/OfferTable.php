<?php

namespace App\Livewire;

use App\Models\Offer;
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

final class OfferTable extends PowerGridComponent
{
    public string $tableName = 'offer-table-wgcpgt-table';

    public $id_dell=0;

     protected $listeners = [
        'offerCreated' => 'refreshOffer',
        'offerUpdated'=>'refreshOffer'

    ];

    #[On('offerCreated')]
    public function refreshOffer()
    {
        $this->render();
    }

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
        return Offer::query();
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
            ->add('description')
            ->add('discount_type')
            ->add('discount_value')
            ->add('start_date_formatted', fn (Offer $model) => Carbon::parse($model->start_date)->format('d/m/Y H:i:s'))
            ->add('end_date_formatted', fn (Offer $model) => Carbon::parse($model->end_date)->format('d/m/Y H:i:s'))
            ->add('is_active')
            ->add('is_active_label', fn ($dish) => $dish->is_active ? 'Yes' : 'No')
            ->add('scope')
            ->add('created_at')
            ->add('details', function ($dish)  {
                return Blade::render('<x-offer-details type="occurrence"   :offer=$offer/>', [ 'offer' => $dish]);
            });
    }

    public function columns(): array
    {
        return [
            Column::action(__('store.offer_action')),

            /* Column::make(__('store.offer_active'), 'is_active')
                ->sortable()
                ->searchable(),
 */
            Column::add()
            ->title(__('store.offer_active'))
            ->field('is_active')
            ->toggleable(hasPermission: true, trueLabel: 'Yes', falseLabel: 'No')
            ->sortable()->visibleInExport(true),

            Column::add()
            ->title(__('store.offer_active'))
            ->field('is_active_label')
            ->visibleInExport(true)->hidden(),




            Column::make(__('store.offer_name'), 'name')
                ->sortable()
                ->searchable(),

            Column::make(__('store.offer_description'), 'description')
                ->sortable()
                ->searchable()->hidden(),

            Column::make(__('store.offer_discount'), 'discount_type')
                ->sortable()
                ->searchable(),

            Column::make(__('store.offer_discount_value'), 'discount_value')
                ->sortable()
                ->searchable(),

            Column::make(__('store.offer_scope'), 'scope')
                ->sortable()
                ->searchable(),

            Column::make(__('store.offer_start'), 'start_date_formatted', 'start_date')
                ->sortable(),

            Column::make(__('store.offer_end'), 'end_date_formatted', 'end_date')
                ->sortable(),

            Column::make(__('store.offer_created_at'), 'created_at_formatted', 'created_at')
                ->sortable()->hidden(),

            Column::make(__('store.offer_created_at'), 'created_at')
                ->sortable()
                ->searchable()->hidden(),
                Column::make(__('store.detalles'), 'details'),
        ];
    }

    public function filters(): array
    {
        return [
            Filter::datetimepicker('start_date'),
            Filter::datetimepicker('end_date'),
        ];
    }

    #[\Livewire\Attributes\On('edit')]
    public function edit($offerId): void
    {
        $offer = Offer::find($offerId);

        if ($offer) {
            $this->dispatch('edit-offer', [
                'id' => $offer->id
            ]);
        } else {
            $this->dispatch('offer-not-found');
        }
    }

    #[\Livewire\Attributes\On('dell')]
    public function dell(): void
    {
        if($this->id_dell!=0){
            $p = Offer::find($this->id_dell);
            if ($p) {
                $name = $p->name;
                $p->delete();
                $this->dispatch('swal', [
                    'title' => __('store.offer_eliminado'),
                    'icon' => 'success',
                    'timer' => 3000,
                ]);
                $this->resetPage();
            } else {
                $this->dispatch('swal', [
                    'title' => __('store.offer_noencontrado'),
                    'icon' => 'warning',
                    'timer' => 3000,
                ]);
            }
        }else{
            $this->dispatch('swal', [
                'title' => __('store.offer_noencontrado'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);
        }
    }

    #[\Livewire\Attributes\On('verif_dell')]
    public function verif_dell($rowId): void
    {
        $this->id_dell=$rowId;
        $p = Offer::find($rowId);
        if ($p) {
            $this->dispatch('verif_swal', [
                'id_dell' => $rowId,
            ]);
        } else {
            $this->dispatch('swal', [
                'title' => __('store.offer_noencontrado'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);
        }
    }

    public function actions(Offer $row): array
    {
        return [
            Button::add('edit')
                ->slot('<i class="fas fa-pencil-alt"></i> ')
                ->id()
                ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
                ->dispatch('edit', ['offerId' => $row->id]),
            Button::add('dell')
                ->slot('<i class="fas fa-trash"></i> ')
                ->id()
                ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
                ->dispatch('verif_dell', ['rowId' => $row->id]),
        ];
    }


    public function onUpdatedToggleable($id, $field, $value): void
    {
        Offer::query()->where('id', $id)->update([
            $field => $value,
        ]);
    }
}
