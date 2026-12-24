<?php


namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Review;
use App\Models\Product;
use App\Models\Reviews;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class ReviewManager extends Component
{
    use WithPagination;

    // Props de filtrado
    public $search = '';
    public $productId = null;
    public $status = null;

    // Campos para crear/editar
    public $reviewId = null;
    public $rating = 5;
    public $title = '';
    public $content = '';
    public $user_id = null;
    public $product_id = null;
    public $mode = 'list'; // 'list' | 'form'

    protected $paginationTheme = 'bootstrap'; // o 'tailwind' según tu proyecto

    protected $rules = [
        'rating' => 'required|integer|min:1|max:5',
        'title' => 'nullable|string|max:255',
        'content' => 'nullable|string',
        'product_id' => 'required|exists:products,id',
        'user_id' => 'required|exists:users,id',
        'status' => 'in:pending,approved,rejected',
    ];

    protected $listeners = [
        'refreshReviews' => '$refresh',
        'editedReview' => 'loadForEdit',
    ];

    public function mount()
    {
        // Opcional: establecer valores por defecto
        $this->product_id = null;
    }

    public function render()
    {
        $reviews = Reviews::query()
            ->when($this->search, function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('content', 'like', '%' . $this->search . '%');
            })
            ->when($this->productId, function ($q) {
                $q->where('product_id', $this->productId);
            })
            ->when($this->status, function ($q) {
                $q->where('status', $this->status);
            })
            ->latest()
            ->paginate(10);

        $products = Product::all();
        $users = User::all();

        return view('livewire.review-manager', [
            'reviews' => $reviews,
            'products' => $products,
            'users' => $users,
        ]);
    }

    // Abrir formulario para crear
    public function create()
    {
        $this->resetForm();
        $this->mode = 'form';
    }

    // Guardar nueva reseña
    public function store()
    {
        $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'product_id' => 'required|exists:products,id',
            'user_id' => 'required|exists:users,id',
            'status' => 'in:pending,approved,rejected',
        ]);

        Reviews::create([
            'rating' => $this->rating,
            'title' => $this->title,
            'content' => $this->content,
            'product_id' => $this->product_id,
            'user_id' => $this->user_id,
            'status' => $this->status ?? 'pending',
        ]);

        session()->flash('message', 'Review creada correctamente.');
        $this->resetForm();
        $this->mode = 'list';
        $this->resetPage();
    }

    // Cargar para editar
    public function loadForEdit($id)
    {
        $review = Reviews::findOrFail($id);
        $this->reviewId = $review->id;
        $this->rating = $review->rating;
        $this->title = $review->title;
        $this->content = $review->content;
        $this->product_id = $review->product_id;
        $this->user_id = $review->user_id;
        $this->status = $review->status;
        $this->mode = 'form';
    }

    // Actualizar reseña
    public function update()
    {
        if (!$this->reviewId) {
            throw ValidationException::withMessages(['reviewId' => 'No se especificó la reseña a actualizar.']);
        }

        $this->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'product_id' => 'required|exists:products,id',
            'user_id' => 'required|exists:users,id',
            'status' => 'in:pending,approved,rejected',
        ]);

        $review = Reviews::find($this->reviewId);
        $review->update([
            'rating' => $this->rating,
            'title' => $this->title,
            'content' => $this->content,
            'product_id' => $this->product_id,
            'user_id' => $this->user_id,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Review actualizada correctamente.');
        $this->resetForm();
        $this->mode = 'list';
        $this->resetPage();
    }

    // Eliminar reseña
    public function delete($id)
    {
        $review = Reviews::find($id);
        if ($review) {
            $review->delete();
            session()->flash('message', 'Review eliminada.');
            $this->resetPage();
        }
    }

    // Cancelar y volver a la lista
    public function cancel()
    {
        $this->resetForm();
        $this->mode = 'list';
    }

    // Utilidades
    protected function resetForm()
    {
        $this->reviewId = null;
        $this->rating = 5;
        $this->title = '';
        $this->content = '';
        $this->product_id = null;
        $this->user_id = null;
        $this->status = 'pending';
    }
}
