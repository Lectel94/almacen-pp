<?php

namespace App\Livewire;

use App\Models\User;
use App\Services\AuditService;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\Facades\Rule;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use Spatie\Permission\Models\Role;


final class UserTable extends PowerGridComponent
{
    public string $tableName = 'user-table-7u1ekp-table';
    public int $id_dell=0;
    protected $listeners = ['userAdded' => '$refresh'];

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


        ];
    }

    /* public function datasource(): Builder
    {
        return User::query()
    ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')    // unión con la tabla de relación
    ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')             // unión con la tabla de roles
    ->select('users.*', 'roles.name as role_name', 'roles.id as role_id');
    } */

    public function datasource(): Builder
    {
        $query = User::query()
            ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->select('users.*', 'roles.name as role_name', 'roles.id as role_id');

        $authUser = auth()->user();

        // Vendedor: solo ve sus clientes (Category1-4) asignados
        if ($authUser->hasRole('Vendedor') && !$authUser->hasRole('Admin')) {
            $query->whereIn('roles.name', User::CLIENT_ROLES)
                ->where('users.vendedor_id', $authUser->id);
        }

        return $query;
    }

    public function relationSearch(): array
    {
        return [];
    }

    public function fields(): PowerGridFields
    {
        $options = $this->roleSelectOptions();


        return PowerGrid::fields()
            ->add('id')
            ->add('name')
            //->add('avatar',  fn ($item) => $item->profile_photo_path ? '<img class="w-8 h-8 rounded-full shrink-0 grow-0" src="' . asset("storage/{$item->profile_photo_path}") . '">': '')

            ->add('business_name')
            ->add('address')
            ->add('phone')

            ->add('email')
            ->add('created_at')

            ->add('updated_at')

            ->add('role_id', fn ($p) => intval($p->role_id))

            ->add('role_id', fn ($dish) => intval($dish->role_id))
            ->add('role_name', function ($dish) use ($options) {
                if (is_null($dish->role_id)) {

                }

                return Blade::render('<x-select-role type="occurrence" :options=$options  :dishId=$dishId  :selected=$selected/>', ['options' => $options, 'dishId' => intval($dish->id), 'selected' => intval($dish->role_id)]);
            })

            ->add('vendedor_name', function ($user) {
                // Solo Admin ve esta info
                if (!auth()->user()->hasRole('Admin')) {
                    return '';
                }

                if (in_array($user->role_name, \App\Models\User::CLIENT_ROLES) && $user->vendedor_id) {
                    $v = \App\Models\User::find($user->vendedor_id);
                    return $v
                        ? '<span class="badge bg-info text-dark">' . e($v->name) . '</span>'
                        : '';
                }

                if ($user->role_name === 'Vendedor') {
                    $count = \App\Models\User::where('vendedor_id', $user->id)->count();
                    return '<span class="badge bg-success">' . $count . ' clientes</span>';
                }

                return '';
            })

            ->add('details', function ($dish)  {
                return Blade::render('<x-user-details type="occurrence"   :user=$user/>', [ 'user' => $dish]);
            });
    }

    public function columns(): array
    {
        $columns = [
            Column::action(__('store.acciones')),
            //Column::make('Avatar', 'avatar'),
            Column::make(__('store.name'), 'name')
                ->sortable()
                ->searchable()
                ->editOnClick(hasPermission: true),
            Column::make('Role', 'role_name', 'role_id')->sortable(),
            Column::make(__('store.business'), 'business_name'),
            Column::make(__('store.phone'), 'phone'),
            Column::make(__('store.correo'), 'email')
                ->sortable()
                ->searchable(),
            Column::make(__('store.creado'), 'updated_at')
                ->sortable()
                ->searchable(),
        ];

        // Solo Admin ve la columna Vendedor
        if (auth()->user()->hasRole('Admin')) {
            $columns[] = Column::make(__('Vendedor'), 'vendedor_name');
        }

        $columns[] = Column::make(__('store.detalles'), 'details');

        return $columns;
    }

    public function filters(): array
    {
        return [
        ];
    }

    /* public function roleSelectOptions(): \Illuminate\Support\Collection
    {
        return Role::all(['id', 'name'])->mapWithKeys(function ($item) {
            return [
                 $item->id => match (strtolower($item->name)) {

                default => $item->name ,
            },
            ];
        });
    } */

    public function roleSelectOptions(): \Illuminate\Support\Collection
        {
            $user = auth()->user();

            // Si el usuario tiene rol Vendedor, excluir ciertos roles
            if ($user->hasRole('Vendedor')) {
                return Role::whereNotIn('name', ['Admin', 'Vendedor', 'Almacen'])
                        ->get(['id', 'name'])
                        ->mapWithKeys(function ($item) {
                            return [
                                $item->id => $item->name,
                            ];
                        });
            }

            // Para otros usuarios, mostrar todos los roles
            return Role::all(['id', 'name'])->mapWithKeys(function ($item) {
                return [
                    $item->id => $item->name,
                ];
            });
        }



    #[\Livewire\Attributes\On('roleChanged')]

    public function roleChanged($roleId, $iduser): void
    {
        // Prevenir que el usuario cambie su propio rol
        if (auth()->id() == $iduser) {
            $this->dispatch('swal', [
                'title' => __('No puedes cambiar tu propio rol'),
                'icon' => 'error',
                'timer' => 3000,
            ]);
            return;
        }

        $user = User::find($iduser);
        $role = Role::find($roleId);
        $auditService = new AuditService();

        if (!$user) {
            $this->dispatch('swal', [
                'title' => __('store.user_noencontrado'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);
            return;
        }

        if (!$role) {
            $this->dispatch('swal', [
                'title' => __('store.noencontrado'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);
            return;
        }

        // Obtener información del rol anterior
        $oldRole = $user->roles->first();

        // Cambiar el rol
        $user->syncRoles($role);

        // Registrar en el audit log y notificar automáticamente
        $auditResult = $auditService->logRoleChange($user, $oldRole, $role);

        if (!$auditResult) {
            Log::warning('No se pudo crear el registro de auditoría');
            // Puedes decidir si mostrar un mensaje o no
        }

        $this->dispatch('swal', [
            'title' => __('store.role_asignado'),
            'icon' => 'success',
            'timer' => 3000,
        ]);
    }

    #[\Livewire\Attributes\On('edit')]
    public function edit($rowId): void
    {
        $user = User::find($rowId);
        if ($user) {
            $this->dispatch('edit-user', ['id' => $user->id, 'name' => $user->name]);
        } else {
            $this->dispatch('user-not-found');
        }
    }












    #[\Livewire\Attributes\On('dell')]
    public function dell(): void
    {
        if($this->id_dell != 0){
            $u = User::with('roles')->find($this->id_dell);
            if ($u) {
                $auditService = new AuditService();

                try {
                    // Verificar si el usuario intenta eliminarse a sí mismo
                    if ($u->id === Auth::id()) {
                        $this->dispatch('swal', [
                            'title' => __('No puedes eliminarte a ti mismo'),
                            'icon' => 'error',
                            'timer' => 4000,
                        ]);
                        return;
                    }

                    // Registrar la eliminación ANTES de eliminar
                    $auditService->logUserDeletion(
                        user: $u,
                        description: "Usuario {$u->name} eliminado del sistema"
                    );

                    // Eliminar el usuario después de capturar los datos
                    $u->delete();

                    $this->dispatch('swal', [
                        'title' => __('store.eliminado'),
                        'icon' => 'success',
                        'timer' => 3000,
                    ]);
                    $this->resetPage();

                } catch (\Exception $e) {
                    // En caso de error, el modelo aún existe
                    $auditService->logAction(
                        action: 'USER_DELETION_FAILED',
                        model: $u,
                        description: "Error al eliminar usuario: " . $e->getMessage(),
                        oldValues: ['error' => $e->getMessage()],
                        newValues: ['status' => 'deletion_failed']
                    );

                    $this->dispatch('swal', [
                        'title' => __('store.error_al_eliminar') . $e->getMessage(),
                        'icon' => 'error',
                        'timer' => 5000,
                    ]);
                }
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

    #[\Livewire\Attributes\On('verif_dell')]
    public function verif_dell($rowId): void
    {
        $this->id_dell=$rowId;
        $u = User::find($rowId);
        if ($u) {


            $this->dispatch('verif_swal', [

                'id_dell' => $rowId,
            ]);

        } else {
            $this->dispatch('swal', [
                'title' => __('store.noencontrado'),
                'icon' => 'warning',
                'timer' => 3000,
            ]);
        }
    }

    public function actions(User $row): array
    {
        $actions = [];

        $actions[] = Button::add('dell')
            ->slot('<i class="fas fa-trash"></i>')
            ->id()
            ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
            ->dispatch('verif_dell', ['rowId' => $row->id]);

        // Solo Admin puede asignar clientes a un Vendedor
        if (auth()->user()->hasRole('Admin') && $row->role_name === 'Vendedor') {
            $actions[] = Button::add('assign-clients-' . $row->id)
                ->slot('<i class="fas fa-user-plus"></i>')
                ->id()
                ->class('pg-btn-white dark:ring-pg-primary-600 dark:border-pg-primary-600 dark:hover:bg-pg-primary-700 dark:ring-offset-pg-primary-800 dark:text-pg-primary-300 dark:bg-pg-primary-700')
                ->dispatch('openAssignClients', ['vendedorId' => $row->id]);
        }

        return $actions;
    }

    public function onUpdatedEditable(string|int $id, string $field, string $value): void
    {
        User::query()->find($id)->update([
            $field=>$value
        ]);
    }

    #[\Livewire\Attributes\On('openAssignClients')]
    public function openAssignClients($vendedorId): void
    {
        $vendedor = User::find($vendedorId);

        if (!$vendedor || !$vendedor->hasRole('Vendedor')) {
            $this->dispatch('swal', [
                'title' => 'El usuario no es un Vendedor válido',
                'icon' => 'warning',
                'timer' => 3000,
            ]);
            return;
        }

        // ⚠️ Usar argumentos NOMBRADOS (no un array)
        $this->dispatch('open-assign-clients-modal',
            vendedorId: (int) $vendedor->id,
            vendedorName: (string) $vendedor->name
        );
    }


    #[\Livewire\Attributes\On('clientsAssigned')]
    public function refreshAfterAssign(): void
    {
        $this->resetPage();
    }




}
