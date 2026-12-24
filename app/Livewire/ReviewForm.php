<?php

namespace App\Livewire;

use App\Models\Reviews;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ReviewForm extends Component
{
    public $productId;
    public $rating = 0;
    public $title;
    public $content;

    protected $rules = [
        'rating' => 'required|integer|min:1|max:5',
        'title' => 'required|string|max:255',
        'content' => 'required|string|max:1000',
    ];

    public function mount($productId)
    {
        $this->productId = $productId;
    }

    public function render()
    {
        return view('livewire.review-form');
    }

    public function submitReview()
    {
        $this->validate();

        // Verificar si el usuario está autenticado
        if (!Auth::check()) {
            session()->flash('error', __('store.debe_login'));
            return;
        }

        // Crear la reseña
        Reviews::create([
            'product_id' => $this->productId,
            'user_id' => Auth::id(),
            'rating' => $this->rating,
            'title' => $this->title,
            'content' => $this->content,
            'status' => 'pending', // Puedes cambiarlo a 'approved' si no necesitas moderación
        ]);

        // Resetear el formulario
        $this->reset(['rating', 'title', 'content']);

        /// Emitir evento específico para este producto
        $this->dispatch('reviewAdded', productId: $this->productId);

        // Mensaje de éxito
        session()->flash('success', __('store.review_env'));
    }

    public function setRating($value)
    {
        $this->rating = $value;
    }
}
