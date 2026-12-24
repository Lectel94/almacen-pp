<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class ProductRating extends Component
{
    public $productId;
    public $averageRating;
    public $totalReviews;
    public $text=false;

    protected $listeners = ['reviewAdded' => 'handleReviewAdded'];

    

    public function mount($productId, $text = false)
    {
        $this->productId = $productId;
        $this->text = $text;
        $this->calculateRating();
    }



    


    public function calculateRating()
    {
        $product = Product::with('reviews')->find($this->productId);

        if ($product && $product->reviews->count() > 0) {
            $avg = $product->reviews->avg('rating');
            $this->averageRating = is_numeric($avg) ? (float)$avg : 0;
            $this->totalReviews = $product->reviews->count();
        } else {
            $this->averageRating = 0;
            $this->totalReviews = 0;
        }
    }

    // Método público para actualizar el rating desde fuera
    public function handleReviewAdded($productId)
    {

           // Solo actualizar si el productId coincide
        if ($productId == $this->productId) {
            $this->calculateRating();
        }


        /* $this->refresh(); // Forzar la actualización del component */
    }

    public function render()
    {

        return view('livewire.product-rating');
    }
}
