<?php

namespace App\Livewire;

use App\Models\Role;
use Livewire\Component;

class AddRole extends Component
{
    public $name, $porciento;

    protected $rules = [
        'name' => 'required|string|max:255',
        'porciento' => ['required', 'regex:/^(0(\.\d{1,2})?)|1(\.00)?$/']
    ];

    public function createRole()
    {
        $this->validate();


        Role::create([
            'name' => $this->name,
            'porciento' => $this->porciento,
            'guard_name' => 'web',
        ]);

        // Opcional: evento para notificar o limpiar el formulario
        $this->dispatch('roleAdded');

        // Limpiar campo
        $this->reset('name', 'porciento');
        $this->dispatch('close-modal');

        // Opcional: emitir evento para actualizar la tabla
        // Si quieres que se actualice automáticamente, en el componente PowerGrid escucha ese evento.
        // Pero PowerGrid suele detectar cambios en la fuente de datos, así que no es obligatorio.
    }


    public function render()
    {
        return view('livewire.add-role');
    }
}
