<?php

namespace App\Livewire;

use App\Models\User;
use App\Services\AuditService;
use Exception;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;


class AddUser extends Component
{


    public $name, $email, $password;
    public $business_name, $address, $phone, $city, $state, $zip_code, $business_type, $tax_id_no, $receiving_hours, $chain_stores, $zone;

    public $showModal = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:6',

        'business_name' => 'required|string|max:255',
        'address' => 'required|string|max:255',
        'phone' => 'required|string|max:50',
        'city' => 'nullable|string|max:100',
        'state' => 'nullable|string|max:100',
        'zip_code' => 'nullable|string|max:20',
        'business_type' => 'nullable|string|max:100',
        'tax_id_no' => 'nullable|string|max:50',
        'receiving_hours' => 'nullable|string|max:100',
        'chain_stores' => 'nullable|string|max:255',
        'zone' => 'nullable|string|max:50',
    ];

     public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }




    public function createUser()
    {
        $this->validate();

        $receiving_hours = empty($this->receiving_hours) ? null : $this->receiving_hours;
        $business_type = empty($this->business_type) ? null : $this->business_type;
        $chain_stores = empty($this->chain_stores) ? null : $this->chain_stores;

        try {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'business_name' => $this->business_name,
                'address' => $this->address,
                'phone' => $this->phone,
                'city' => $this->city,
                'state' => $this->state,
                'zip_code' => $this->zip_code,
                'business_type' => $business_type,
                'tax_id_no' => $this->tax_id_no,
                'receiving_hours' => $receiving_hours,
                'chain_stores' => $chain_stores,
                'zone' => $this->zone,
            ]);

            $user->assignRole('Guest');

            // Registrar en el audit log
            $auditService = new AuditService();
            $auditService->logUserCreation(
                user: $user,
                description: "Nuevo usuario creado: {$user->name} ({$user->email})",
                roleAssigned: 'Guest'
            );

            $this->dispatch('userAdded');
            $this->resetInputFields();
            $this->closeModal();

            $this->dispatch('swal', [
                'title' => __('store.user_added'),
                'icon' => 'success',
                'timer' => 3000,
            ]);

        } catch (Exception $e) {
            // Registrar error en auditoría
            $auditService = new AuditService();
            $auditService->logAction(
                action: 'USER_CREATION_FAILED',
                description: "Error al crear usuario: " . $e->getMessage(),
                oldValues: [
                    'attempted_data' => [
                        'name' => $this->name,
                        'email' => $this->email,
                        'business_name' => $this->business_name
                    ],
                    'error' => $e->getMessage()
                ],
                newValues: [
                    'status' => 'creation_failed',
                    'error_time' => now()->toDateTimeString()
                ]
            );

            $this->dispatch('swal', [
                'title' => __('store.error_al_crear_usuario') . $e->getMessage(),
                'icon' => 'error',
                'timer' => 5000,
            ]);
        }
    }

    private function resetInputFields()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->business_name = '';
        $this->address = '';
        $this->phone = '';
        $this->city = '';
        $this->state = '';
        $this->zip_code = '';
        $this->business_type = '';
        $this->tax_id_no = '';
        $this->receiving_hours = '';
        $this->chain_stores = '';
        $this->zone = '';
    }
    public function render()
    {
        return view('livewire.add-user');
    }
}
