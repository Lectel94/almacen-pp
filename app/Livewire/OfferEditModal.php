<?php

namespace App\Livewire;

use App\Models\Offer;
use App\Models\Product;
use App\Models\Category;
use App\Models\OfferApplicable;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Illuminate\Validation\Rule;

class OfferEditModal extends Component
{
    public $isOpen = false;
    public $offer;

    public $name = '';
    public $description = '';
    public $discount_type = 'percentage';
    public $discount_value = '';
    public $start_date;
    public $end_date;
    public $is_active = true;
    public $scope = 'specific';

    public $selectedProducts = [];
    public $selectedCategories = [];

    public $productSearch = '';
    public $categorySearch = '';

    public $availableProducts = [];
    public $availableCategories = [];

    protected $listeners = ['openEditModal' => 'openModal'];

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    if ($this->discount_type === 'percentage' && $value > 100) {
                        $fail(__('store.offer_validation_discount_percentage_max'));
                    }
                },
            ],
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_active' => 'boolean',
            'scope' => 'required|in:specific,category,all',
            'selectedProducts' => [
                Rule::requiredIf(fn() => $this->scope === 'specific'),
                'array',
                function ($attribute, $value, $fail) {
                    if ($this->scope === 'specific' && empty($value)) {
                        $fail(__('store.offer_validation_products_required'));
                    }
                },
            ],
            'selectedCategories' => [
                Rule::requiredIf(fn() => $this->scope === 'category'),
                'array',
                function ($attribute, $value, $fail) {
                    if ($this->scope === 'category' && empty($value)) {
                        $fail(__('store.offer_validation_categories_required'));
                    }
                },
            ],
        ];
    }

    #[\Livewire\Attributes\On('edit-offer')]
    public function openModal($data)
    {
        $offerId=$data['id'];

        $this->offer = Offer::findOrFail($offerId);
        $this->loadOfferData();
        $this->isOpen = true;
        $this->resetErrorBag();
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->reset(['offer']);
        $this->resetErrorBag();
    }

    private function loadOfferData()
    {
        $this->name = $this->offer->name;
        $this->description = $this->offer->description;
        $this->discount_type = $this->offer->discount_type;
        $this->discount_value = $this->offer->discount_value;
        $this->start_date = $this->offer->start_date->format('Y-m-d\TH:i');
        $this->end_date = $this->offer->end_date->format('Y-m-d\TH:i');
        $this->is_active = $this->offer->is_active;
        $this->scope = $this->offer->scope;

        $this->loadSelectedItems();
    }

    private function loadSelectedItems()
    {
        $applicables = $this->offer->offerApplicables;

        $this->selectedProducts = $applicables
            ->whereNotNull('product_id')
            ->pluck('product_id')
            ->toArray();

        $this->selectedCategories = $applicables
            ->whereNotNull('category_id')
            ->pluck('category_id')
            ->toArray();
    }

    // Sincronización en tiempo real para todos los campos
    public function updated($property, $value)
    {
        // Validación en tiempo real para campos de formulario
        if (in_array($property, ['name', 'discount_value', 'start_date', 'end_date'])) {
            $this->validateOnly($property);
        }

        // Búsqueda en tiempo real para productos
        if ($property === 'productSearch') {
            $this->searchProducts($value);
        }

        // Búsqueda en tiempo real para categorías
        if ($property === 'categorySearch') {
            $this->searchCategories($value);
        }

        // Cuando cambia el tipo de descuento, resetear validación
        if ($property === 'discount_type') {
            $this->resetValidation('discount_value');
        }

        // Cuando cambia el alcance, limpiar selecciones no relevantes
        if ($property === 'scope') {
            $this->handleScopeChange($value);
        }
    }

    private function searchProducts($searchTerm)
    {
        if (strlen($searchTerm) >= 2) {
            $this->availableProducts = Product::where('name', 'like', "%{$searchTerm}%")
                ->where('active', true)
                ->limit(10)
                ->get();
        } else {
            $this->availableProducts = [];
        }
    }

    private function searchCategories($searchTerm)
    {
        if (strlen($searchTerm) >= 2) {
            $this->availableCategories = Category::where('name', 'like', "%{$searchTerm}%")
                ->limit(10)
                ->get();
        } else {
            $this->availableCategories = [];
        }
    }

    private function handleScopeChange($newScope)
    {
        // Limpiar selecciones cuando cambia el scope
        if ($newScope === 'all') {
            $this->selectedProducts = [];
            $this->selectedCategories = [];
            $this->productSearch = '';
            $this->categorySearch = '';
            $this->availableProducts = [];
            $this->availableCategories = [];
        } elseif ($newScope === 'specific') {
            $this->selectedCategories = [];
            $this->categorySearch = '';
            $this->availableCategories = [];
            $this->resetValidation('selectedCategories');
        } elseif ($newScope === 'category') {
            $this->selectedProducts = [];
            $this->productSearch = '';
            $this->availableProducts = [];
            $this->resetValidation('selectedProducts');
        }
    }

    public function addProduct($productId)
    {
        $product = Product::find($productId);
        if ($product && !in_array($productId, $this->selectedProducts)) {
            $this->selectedProducts[] = $productId;
            $this->productSearch = '';
            $this->availableProducts = [];
            $this->resetValidation('selectedProducts');
        }
    }

    public function removeProduct($index)
    {
        if (isset($this->selectedProducts[$index])) {
            unset($this->selectedProducts[$index]);
            $this->selectedProducts = array_values($this->selectedProducts);
            $this->resetValidation('selectedProducts');
        }
    }

    public function addCategory($categoryId)
    {
        $category = Category::find($categoryId);
        if ($category && !in_array($categoryId, $this->selectedCategories)) {
            $this->selectedCategories[] = $categoryId;
            $this->categorySearch = '';
            $this->availableCategories = [];
            $this->resetValidation('selectedCategories');
        }
    }

    public function removeCategory($index)
    {
        if (isset($this->selectedCategories[$index])) {
            unset($this->selectedCategories[$index]);
            $this->selectedCategories = array_values($this->selectedCategories);
            $this->resetValidation('selectedCategories');
        }
    }

    public function update()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $this->offer->update([
                    'name' => $this->name,
                    'description' => $this->description,
                    'discount_type' => $this->discount_type,
                    'discount_value' => $this->discount_value,
                    'start_date' => $this->start_date,
                    'end_date' => $this->end_date,
                    'is_active' => $this->is_active,
                    'scope' => $this->scope,
                ]);

                $this->offer->offerApplicables()->delete();

                if ($this->scope === 'specific') {
                    foreach ($this->selectedProducts as $productId) {
                        OfferApplicable::create([
                            'offer_id' => $this->offer->id,
                            'product_id' => $productId,
                            'category_id' => null,
                        ]);
                    }
                } elseif ($this->scope === 'category') {
                    foreach ($this->selectedCategories as $categoryId) {
                        OfferApplicable::create([
                            'offer_id' => $this->offer->id,
                            'category_id' => $categoryId,
                            'product_id' => null,
                        ]);
                    }
                } elseif ($this->scope === 'all') {
                    // ✅ NUEVO: Crear un registro especial para ofertas que aplican a todos los productos
                    OfferApplicable::create([
                        'offer_id' => $this->offer->id,
                        'product_id' => null,
                        'category_id' => null,
                    ]);
                }

                $this->closeModal();
                $this->dispatch('offerUpdated');
                $this->dispatch('showToast', 'success', __('store.offer_updated_success'));
            });
        } catch (\Exception $e) {
            $this->dispatch('showToast', 'error', __('store.offer_update_error') . $e->getMessage());
        }
    }

    public function render()
    {
        $selectedProductsData = Product::whereIn('id', $this->selectedProducts)->get();
        $selectedCategoriesData = Category::whereIn('id', $this->selectedCategories)->get();

        return view('livewire.offer-edit-modal', [
            'selectedProductsData' => $selectedProductsData,
            'selectedCategoriesData' => $selectedCategoriesData,
        ]);
    }
}
