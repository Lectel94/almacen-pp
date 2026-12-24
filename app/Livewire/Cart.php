<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\TempCart;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Cart extends Component
{
    public $cartItemsAux = [];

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

    public function saveCartDB()
    {
        if (Auth::check()) {
            // Convertir $this->cartItemsAux a array simple para guardar
            $items = [];
            foreach ($this->cartItemsAux as $productId => $item) {
                $items[] = [
                    'product_id' => $productId,
                    'quantity' => $item['quantity']
                ];
            }

            // Buscar si ya existe un carrito no finalizado
            $tempCart = TempCart::where('user_id', auth()->id())->first();

            if ($tempCart) {
                $tempCart->items = json_encode($items);
                $tempCart->save();
            } else {
                TempCart::create([
                    'user_id' => auth()->id(),
                    'items' => json_encode($items),
                ]);
            }
        }
    }

    public function loadCartFromDB()
    {
        if (Auth::check()) {
            $tempCart = TempCart::where('user_id', auth()->id())->first();
            if ($tempCart) {
                $items = json_decode($tempCart->items, true);
                $this->cartItemsAux = [];

                foreach ($items as $item) {
                    $product = Product::find($item['product_id']);
                    if ($product) {
                        $this->cartItemsAux[$product->id] = [
                            'product' => $product,
                            'quantity' => $item['quantity']
                        ];
                    }
                }
            }
        }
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

    public function render()
    {
        // Usar los datos cargados en $cartItemsAux
        $cartItems = $this->cartItemsAux;
        $total = 0;
        foreach ($cartItems as $item) {

            //$total += $item['product']->precio_por_rol * $item['quantity'];

            $total += number_format($item['product']->precio_por_rol,2,'.', '') * $item['quantity'];
        }

        return view('livewire.cart', [
            'cartItems' => $cartItems,
            'total' => $total,
        ]);
    }
}
