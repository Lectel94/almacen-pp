<?php

namespace App\Livewire;

use App\Mail\MailInvoiceOrder;
use App\Models\Invoice;
use App\Models\User;
use Exception;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\Facades\Rule;
use PowerComponents\LivewirePowerGrid\Traits\WithExport;
use PowerComponents\LivewirePowerGrid\Components\SetUp\Exportable;

final class InvoiceTable extends PowerGridComponent
{
    public string $tableName = 'invoice-table-oouokz-table';
    public int $id_dell=0;
    public int $id_send=0;

    /* public $filteredTotal = 0;

    protected $listeners = ['refreshTotal' => 'calculateFilteredTotal'];
 */
    use WithExport;

    public string $sortField = 'id';

      public string $sortDirection = 'desc';


    /*   // Después de cada renderizado, calculamos el total con la colección filtrada
    public function updated($name, $value)
    {
        // cuando cambian filtros o búsqueda, recalcular
        $this->calculateFilteredTotal();
    }

    public function calculateFilteredTotal()
    {
        // Obtenemos la colección filtrada desde PowerGrid
        // PowerGrid no expone directamente la colección filtrada en el componente,
        // así que usamos la misma query con los filtros aplicados.
        // Si usas scope o filtros, asegúrate de apklderlos aquí.
        $query = Invoice::query();

        // Aplica filtros manuales si es necesario (ejemplo):
        // if ($this->country) { $query->where('country_id', $this->country); }
        // if ($this->search) { $query->where('name', 'like', '%' . $this->search . '%'); }

        // Si PowerGrid ya maneja filtros, puedes intentar obtener la colección filtrada de alguna forma:
        // Por simplicidad, asumiremos que PowerGrid aplica los filtros en la consulta base.
        $this->filteredTotal = (float) $query->sum('total_amount');
    } */

    public function onUpdated(): void
    {
        $this->calculateFilteredTotal();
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


                PowerGrid::exportable(fileName: 'my-export-file')

               ->type(Exportable::TYPE_XLS, Exportable::TYPE_CSV)
               ->csvSeparator(separator: '|')
        ];
    }

    public function datasource(): Builder
    {
        return Invoice::query()
        ->leftJoin('orders', 'invoices.order_id', '=', 'orders.id')
        ->leftJoin('users', 'orders.user_id', '=', 'users.id')


        ->select('invoices.*',
        'orders.number as order_number',
        'users.name as user_name',
        );
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')

            ->add('order_id', fn ($p) => intval($p->order_id))
            ->add('order_number', fn ($p) => $p->order ? (string) $p->order->number : 'Sin number')

            ->add('user_id', fn ($p) => $p->order ? (string) $p->order->user_id : 'Sin orden')
            ->add('user_name')

            ->add('total_amount')

            ->add('paid')
            ->add('paid_label', fn ($dish) => $dish->paid ? 'Yes' : 'No')

            ->add('payment_method')



            ->add('created_at')
            ->add('updated_at');
    }

    public function columns(): array
    {
        return [
            Column::action(__('store.acciones')),
            Column::make(__('store.order_number'), 'order_number','order_id')->sortable()->visibleInExport(true)
                ->searchable(),
            Column::make(__('store.user'), 'user_name','user_name')->sortable()
                ->visibleInExport(true),

            Column::make(__('store.total_factura'), 'total_amount')->sortable()
                ->searchable()->visibleInExport(true)
                ->withSum('Total', header: true, footer: true),

            Column::add()
            ->title(__('store.paid'))
            ->field('paid')
            ->toggleable(hasPermission: true, trueLabel: 'Yes', falseLabel: 'No')
            ->sortable()->visibleInExport(true),

            Column::add()
            ->title(__('store.paid'))
            ->field('paid_label')
            ->visibleInExport(true)->hidden(),



            Column::make(__('store.payment_method'), 'payment_method')->editOnClick(hasPermission:true)->visibleInExport(true),

            Column::make(__('store.creado'), 'created_at')
                ->sortable()
                ->searchable()->visibleInExport(true),


        ];
    }

     public function filters(): array
    {
        return [
            Filter::inputText('order_number', 'orders.number')->placeholder('Order number'),

            Filter::inputText('payment_method', 'payment_method')->placeholder('Payment Method'),

            Filter::boolean('paid', 'paid')
                ->label('Paid', 'Not paid'),

             Filter::select('user_name', 'user_id')
                ->dataSource(User::all())
                ->optionLabel('name')
                ->optionValue('id'),

                Filter::number('total_amount', 'total_amount')
                ->thousands('.')
                ->decimal(',')
                ->placeholder('lowest', 'highest'),

        ];
    }

    #[\Livewire\Attributes\On('download')]
    public function download($rowId)
    {
        $factura = Invoice::findOrFail($rowId);
        $filePath = $factura->pdf_path;

        // Verificar si el archivo existe
        if (!Storage::exists($filePath)) {
            // Aquí emites el evento con el mensaje
            $this->dispatch('swal', [
                'title' => __('store.pdf_no_encontrado'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);

        }else{
            return Storage::download($filePath);
        }


    }

    #[\Livewire\Attributes\On('send_mail_verify')]
    public function send_mail_verify($rowId): void
    {
        $this->id_send=$rowId;
        $invoice = Invoice::find($rowId);
        $order=$invoice->order;

        if ($invoice) {


            $this->dispatch('verif_swal_mail', [

                'id_send' => $order->number,
            ]);

        } else {
            $this->dispatch('swal', [
                'title' => __('store.noencontrado'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);
        }
    }

    #[\Livewire\Attributes\On('send_mail')]
    public function send_mail(): void
    {

        $factura = Invoice::find($this->id_send);

        // Verificar la factura

            if (!$factura) {
                $this->dispatch('swal', [
                'title' => __('store.facturanoencontrado'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);
            }else{

                if($factura->mail_send===1){
                    $this->dispatch('swal', [
                        'title' => __('store.yaenviado'),
                        'icon' => 'warning',
                        'timer' => 4000,
                    ]);
                }else{


                    $order=$factura->order;

                    if (!$order) {
                            $this->dispatch('swal', [
                            'title' => __('store.ordennoencontrado'),
                            'icon' => 'warning',
                            'timer' => 3000,
                        ]);
                    }else{

                        if($order->status->description!='Completed'){
                            $this->dispatch('swal', [
                                'title' => __('store.orden_no_completada'),
                                'icon' => 'warning',
                                'timer' => 3000,
                            ]);
                        }else{



                            $filePath = $factura->pdf_path;

                            if (!Storage::exists($filePath)) {
                                $this->dispatch('swal', [
                                'title' => __('store.pdfnoencontrado'),
                                'icon' => 'warning',
                                'timer' => 3000,
                            ]);
                            } else {
                                // Enviar el email
                            try {
                                        Mail::to($order->user->email)->send(new MailInvoiceOrder($order, $filePath));
                                        $factura->mail_send=true;
                                        $factura->save();
                                        $this->dispatch('swal', [
                                            'title' => __('store.facturaenviadaok'),
                                            'icon' => 'success',
                                            'timer' => 3000,
                                        ]);
                                    } catch (Exception $e) {
                                        $this->dispatch('swal', [
                                            'title' => 'Error al enviar la factura: ' . $e->getMessage(),
                                            'icon' => 'error',
                                            'timer' => 8000,
                                        ]);
                                        // Aquí puedes también registrar el error si deseas
                                    }

                            }
                        }


                    }




                }
            }


    }



    public function actions(Invoice $row): array
    {
        return [
            Button::add('download')
                ->slot('<i class="fas fa-download" title="Descargar factura"></i>')
                ->id()
                ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
                ->dispatch('download', ['rowId' => $row->id]),
                Button::add('send')
                ->slot('<i class="fas fa-envelope" title="Enviar factura por correo"></i>')
                ->id()
                ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
                ->dispatch('send_mail_verify', ['rowId' => $row->id]),
        ];
    }

    public function onUpdatedEditable(string|int $id, string $field, string $value): void
    {
        Invoice::query()->find($id)->update([
            $field=>$value
        ]);
    }

    public function onUpdatedToggleable($id, $field, $value): void
    {
        Invoice::query()->where('id', $id)->update([
            $field => $value,
        ]);
    }


    public function actionRules($row): array
    {
       return [
            // Hide button edit for ID 1
            Rule::button('send')
                ->when(fn($row) => $row->mail_send === 1)
                ->hide(),
        ];
    }

}
