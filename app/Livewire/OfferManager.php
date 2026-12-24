<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Offer;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Validation\Rule;

class OfferManager extends Component
{
    use WithPagination;



    // Form properties
    public $offerId = null;
    public $name = '';
    public $description = '';
    public $discount_type = 'percentage';
    public $discount_value = 0;
    public $start_date = '';
    public $end_date = '';
    public $is_active = true;
    public $scope = 'product';
    public $selectedProducts = [];
    public $selectedCategories = [];

    // UI state
    public $showForm = false;
    public $formTitle = 'Crear Oferta';
    public $search = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'discount_type' => 'required|in:percentage,fixed',
        'discount_value' => 'required|numeric|min:0',
        'start_date' => 'required|date|after_or_equal:today',
        'end_date' => 'required|date|after:start_date',
        'is_active' => 'boolean',
        'scope' => 'required|in:product,category',
        'selectedProducts' => 'required_if:scope,product|array',
        'selectedProducts.*' => 'exists:products,id',
        'selectedCategories' => 'required_if:scope,category|array',
        'selectedCategories.*' => 'exists:categories,id',
    ];

    // Elimina el método mount() o déjalo vacío
    public function mount()
    {
        // No necesitas cargar datos aquí
    }

    public function render()
    {
        $query = Offer::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        $offers = $query->latest()->paginate(10);

        // Pasar los datos necesarios a la vista
        return view('livewire.offer-manager', [
            'offers' => $offers,
            'products' => Product::where('active', true)->get(),
            'categories' => Category::all()
        ]);
    }

    public function create()
    {
        $this->resetForm();
        $this->formTitle = 'Crear Oferta';
        $this->showForm = true;
    }

    public function edit($id)
    {
        $offer = Offer::with(['products', 'categories'])->findOrFail($id);

        $this->offerId = $offer->id;
        $this->name = $offer->name;
        $this->description = $offer->description;
        $this->discount_type = $offer->discount_type;
        $this->discount_value = $offer->discount_value;
        $this->start_date = $offer->start_date->format('Y-m-d\TH:i');
        $this->end_date = $offer->end_date->format('Y-m-d\TH:i');
        $this->is_active = $offer->is_active;
        $this->scope = $offer->scope;

        // Manejar arrays vacíos si no hay relaciones
        if ($offer->scope === 'product') {
            $this->selectedProducts = $offer->products->isNotEmpty() ? $offer->products->pluck('id')->toArray() : [];
        } else {
            $this->selectedCategories = $offer->categories->isNotEmpty() ? $offer->categories->pluck('id')->toArray() : [];
        }

        $this->formTitle = 'Editar Oferta';
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate();

        $offerData = [
            'name' => $this->name,
            'description' => $this->description,
            'discount_type' => $this->discount_type,
            'discount_value' => $this->discount_value,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_active' => $this->is_active,
            'scope' => $this->scope,
        ];

        if ($this->offerId) {
            $offer = Offer::findOrFail($this->offerId);
            $offer->update($offerData);
            $message = 'Oferta actualizada correctamente';
        } else {
            $offer = Offer::create($offerData);
            $message = 'Oferta creada correctamente';
        }

        // Sync applicable items
        $offer->offerApplicables()->delete();

        if ($this->scope === 'product' && !empty($this->selectedProducts)) {
            foreach ($this->selectedProducts as $productId) {
                $offer->offerApplicables()->create([
                    'product_id' => $productId,
                    'category_id' => null
                ]);
            }
        } elseif ($this->scope === 'category' && !empty($this->selectedCategories)) {
            foreach ($this->selectedCategories as $categoryId) {
                $offer->offerApplicables()->create([
                    'product_id' => null,
                    'category_id' => $categoryId
                ]);
            }
        }

        $this->resetForm();
        $this->showForm = false;
        session()->flash('success', $message);
    }

    public function delete($id)
    {
        $offer = Offer::findOrFail($id);
        $offer->delete();

        session()->flash('success', 'Oferta eliminada correctamente');
    }

    public function toggleStatus($id)
    {
        $offer = Offer::findOrFail($id);
        $offer->update(['is_active' => !$offer->is_active]);

        $status = $offer->is_active ? 'activada' : 'desactivada';
        session()->flash('success', "Oferta {$status} correctamente");
    }

    private function resetForm()
    {
        $this->reset([
            'offerId',
            'name',
            'description',
            'discount_type',
            'discount_value',
            'start_date',
            'end_date',
            'is_active',
            'scope',
            'selectedProducts',
            'selectedCategories'
        ]);
    }

    public function updatedScope()
    {
        $this->selectedProducts = [];
        $this->selectedCategories = [];
    }
}
