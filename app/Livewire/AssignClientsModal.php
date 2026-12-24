<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;

class AssignClientsModal extends Component
{
    public bool $isOpen = false;
    public ?int $vendedorId = null;
    public string $vendedorName = '';
    public array $selectedClients = [];
    public string $search = '';

    #[\Livewire\Attributes\On('open-assign-clients-modal')]
    public function open($vendedorId = null, $vendedorName = null): void
    {
        // Si Livewire pasó un único array (forma antigua), lo desenvolvemos
        if (is_array($vendedorId)) {
            $vendedorName = $vendedorId['vendedorName'] ?? '';
            $vendedorId   = $vendedorId['vendedorId']   ?? null;
        }

        if (!$vendedorId) {
            return;
        }

        if (!auth()->user()->hasRole('Admin')) {
            return;
        }

        $vendedor = User::find($vendedorId);
        if (!$vendedor || !$vendedor->hasRole('Vendedor')) {
            $this->dispatch('swal', [
                'title' => 'Vendedor no válido',
                'icon' => 'error',
                'timer' => 3000,
            ]);
            return;
        }

        $this->vendedorId   = (int) $vendedor->id;
        $this->vendedorName = (string) ($vendedorName ?? $vendedor->name);

        // Pre-cargar clientes (Category1-4) ya asignados a este vendedor
        $this->selectedClients = User::where('vendedor_id', $this->vendedorId)
            ->whereHas('roles', fn ($q) => $q->whereIn('name', User::CLIENT_ROLES))
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->toArray();

        $this->search = '';
        $this->isOpen = true;
    }

    public function close(): void
    {
        $this->isOpen = false;
        $this->vendedorId = null;
        $this->vendedorName = '';
        $this->selectedClients = [];
        $this->search = '';
    }

    public function save(): void
    {
        if (!$this->vendedorId) {
            return;
        }

        if (!auth()->user()->hasRole('Admin')) {
            $this->dispatch('swal', [
                'title' => 'No autorizado',
                'icon' => 'error',
                'timer' => 3000,
            ]);
            return;
        }

        $vendedor = User::find($this->vendedorId);
        if (!$vendedor || !$vendedor->hasRole('Vendedor')) {
            $this->dispatch('swal', [
                'title' => 'Vendedor no válido',
                'icon' => 'error',
                'timer' => 3000,
            ]);
            return;
        }

        $clientIds = collect($this->selectedClients)
            ->map(fn ($id) => (int) $id)
            ->toArray();

        // 1) Desasignar los que se quitaron de la selección
        User::where('vendedor_id', $this->vendedorId)
            ->whereNotIn('id', $clientIds)
            ->update(['vendedor_id' => null]);

        // 2) Asignar los nuevos (solo si son Category1-4)
        if (!empty($clientIds)) {
            $validIds = User::whereIn('id', $clientIds)
                ->whereHas('roles', fn ($q) => $q->whereIn('name', User::CLIENT_ROLES))
                ->pluck('id')
                ->toArray();

            if (!empty($validIds)) {
                User::whereIn('id', $validIds)
                    ->update(['vendedor_id' => $this->vendedorId]);
            }
        }

        $this->dispatch('swal', [
            'title' => 'Clientes asignados correctamente',
            'icon' => 'success',
            'timer' => 3000,
        ]);

        $this->dispatch('clientsAssigned')->to(UserTable::class);
        $this->close();
    }

    public function render()
    {
        if (!$this->isOpen) {
            return view('livewire.assign-clients-modal', ['clientes' => collect()]);
        }

        // Mostrar solo clientes Category1-4 que estén sin asignar o ya sean de este vendedor
        $query = User::query()
            ->whereHas('roles', fn ($q) => $q->whereIn('name', User::CLIENT_ROLES))
            ->where(function ($q) {
                $q->whereNull('vendedor_id')
                  ->orWhere('vendedor_id', $this->vendedorId);
            });

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('business_name', 'like', '%' . $this->search . '%');
            });
        }

        return view('livewire.assign-clients-modal', [
            'clientes' => $query->with('roles')->orderBy('name')->get(),
        ]);
    }
}
