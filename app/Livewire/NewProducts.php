<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class NewProducts extends Component
{
    public $newProducts;
    public $limit = 8;

    public function mount()
    {
        $this->loadNewProducts();
    }

    public function loadNewProducts()
    {
        $products = Product::with(['category', 'variant'])
            ->where('active', true)
            ->where('created_at', '>=', now()->subDays(30))
            ->orderBy('created_at', 'desc')
            ->take($this->limit)
            ->get();

        $this->newProducts = $products->map(function($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'image_url' => $product->image_url,
                'has_offer'=>Auth::check() ? $product->has_offer : $product->has_offer,
                'price' => Auth::check() ? number_format($product->precio_por_rol, 2, '.', '') : $product->list_price,
                'price_sin_oferta' => Auth::check() ? number_format($product->price_without_offers, 2, '.', '') : $product->price_without_offers,
                'list_price' => $product->list_price,
                'created_at' => $product->created_at,
                'days_ago' => $product->created_at->diffInDays(now()),
                'is_new' => $product->created_at->gte(now()->subDays(7)),
                'days_ago_text' => __('store.days_ago', ['days' => $product->created_at->diffInDays(now())]),
            ];
        });
    }

    public function refreshProducts()
    {
        $this->loadNewProducts();
    }

    public function render()
    {
        // Retornar HTML vacío si no hay productos
        if ($this->newProducts->isEmpty()) {
            return <<<'HTML'
<div></div>
HTML;
        }

        return view('livewire.new-products');
    }
}
