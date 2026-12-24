<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Order;
use App\Models\Product; // Si tienes productos, para cargarlos

class AddOrderAdmin extends Component
{
    public $users = [];
    public $products = [];

    public $selectedUserId = null; // Usuario seleccionado
    public $productId = null;
    public $quantity = 1;

    protected $rules = [
        'selectedUserId' => 'required|exists:users,id',
        'productId' => 'required|exists:products,id',
        'quantity' => 'required|numeric|min:1',
    ];

    public function mount()
    {
        $this->users = User::all(); // O ajusta según tu lógica
        $this->products = Product::all();
    }

    public function createOrder()
    {
        $this->validate();

        Order::create([
            'user_id' => $this->selectedUserId,
            'product_id' => $this->productId,
            'quantity' => $this->quantity,
        ]);

        session()->flash('message', __('store.orden_creada'));

        // Resetear campos
        $this->reset(['selectedUserId', 'productId', 'quantity']);
    }

    public function render()
    {
        return view('livewire.add-order-admin');
    }
}
