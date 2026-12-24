<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\User;
use Livewire\Component;

class AdminCart extends Component
{
    public $cartItemsAux = [];
    public $selectedUserId= null;

    public function mount()
    {
        $this->loadCart();
    }

    public function removeFromCart($productId)
    {
        unset($this->cartItemsAux[$productId]);
        $this->saveCart();
        $this->loadCart();
        // Emitir evento para que Alpine actualice
        $this->dispatch('updateCart');
    }

    public function clearCart()
    {
        $this->reset('cartItemsAux'); // o la forma que uses para limpiar el carrito
         $this->saveCart();
        $this->loadCart(); // si tienes otro método para recargar
        $this->dispatch('updateCart'); // para actualizar otros componentes si es necesario
    }

    public function loadCart()
    {

        $userId = session('selected_user_id');
        if ($userId) {
            $this->selectedUserId = $userId;
        }
        $cartSession = session()->get('cart', []);
        $this->cartItemsAux = [];

        foreach ($cartSession as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $this->cartItemsAux[$product->id] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                ];
            }
        }
    }

    public function saveCart()
    {
        // Cuando guardes, solo guardas IDs y cantidades
        $cartToSave = [];
        foreach ($this->cartItemsAux as $productId => $item) {
            $cartToSave[] = [
                'product_id' => $productId,
                'quantity' => $item['quantity'],
            ];
        }
        session()->put('cart', $cartToSave);
    }

    public function PrecioProductoParaUsuario(Product $product)
    {
        if (!$this->selectedUserId) {
            return $product->list_price;
        }
        $user = User::find($this->selectedUserId);
        if ($user) {
            return $product->precioParaUsuario($user);
        }
        return $product->list_price;
    }

    public function render()
    {
        // Usar los datos cargados en $cartItemsAux
        $cartItems = $this->cartItemsAux;
        $total = 0;
        foreach ($cartItems as $item) {

            $total += number_format($this->PrecioProductoParaUsuario($item['product']),2,'.', '') * $item['quantity'];
        }

        return view('livewire.admin-cart', [
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }
}
