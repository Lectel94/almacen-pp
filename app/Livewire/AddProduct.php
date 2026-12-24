<?php
// app/Livewire/AddProduct.php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Vendor;
use App\Models\Warehouse;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Log;

class AddProduct extends Component
{
    use WithFileUploads;

    public $name, $description, $sku, $barcode, $stock, $min_stock;
    public $list_price = 0, $cost_unit = 0;
    public $total_value = 0, $potencial_revenue = 0, $potencial_profit = 0;
    public $profit_margin = 0, $markup = 0;
    public $warehouse_id, $category_id, $variant_id, $vendor_id;

    public $margin = 15;

    public $warehouses = [];
    public $variants = [];
    public $vendors = [];
    public $categories = [];
    public $active = false;
    public $showModal = false;
    public $image_url;

    const DEFAULT_MARGIN = 15;

    public function mount()
    {
        $this->warehouses = Warehouse::all();
        $this->variants = Variant::all();
        $this->vendors = Vendor::all();
        $this->categories = Category::all();
    }

    public function openModal()
    {
        $this->resetForm();
        $this->resetErrorBag();
        $this->showModal = true;

        // Enfocar el input del escáner automáticamente
        $this->dispatch('focus-barcode');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
        $this->resetErrorBag();
    }

    public function updated($field)
    {
        if (in_array($field, ['cost_unit', 'margin'])) {
            $this->calculatePrice();
        }
    }

    /**
     * Calcula list_price desde costo + margen
     * precio = costo / (1 - margen/100)
     */
    public function calculatePrice()
    {
        $cost   = (float) $this->cost_unit;
        $margin = (float) $this->margin;

        if ($cost > 0 && $margin >= 0 && $margin < 100) {
            $this->list_price = round($cost / (1 - $margin / 100), 2);
            $this->markup     = round((($this->list_price - $cost) / $cost) * 100, 2);
            $this->profit_margin = $margin;
        } elseif ($cost <= 0) {
            // Sin costo no se puede calcular
            $this->list_price    = 0;
            $this->markup        = 0;
            $this->profit_margin = 0;
        }
    }

    protected $rules = [
        'name'              => 'required|string|min:2|max:255',
        'description'       => 'nullable|string|max:2000',
        'active'            => 'boolean',
        'image_url'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'sku'               => 'nullable|string|max:100',
        'barcode'           => 'nullable|string|max:100',
        'stock'             => 'required|integer|min:0|max:999999',
        'min_stock'         => 'nullable|integer|min:0|max:999999',
        'cost_unit'         => 'required|numeric|min:0.01|max:999999',
        'margin'            => 'required|numeric|min:0|max:99',
        'list_price'        => 'required|numeric|min:0.01|max:999999',
        'warehouse_id'      => 'nullable|exists:warehouses,id',
        'category_id'       => 'required|exists:categories,id',
        'variant_id'        => 'nullable|exists:variants,id',
        'vendor_id'         => 'nullable|exists:vendors,id',
    ];

    protected $messages = [
        'name.required'      => 'El nombre del producto es obligatorio',
        'name.min'           => 'El nombre debe tener al menos 2 caracteres',
        'stock.required'     => 'El stock es obligatorio',
        'stock.min'          => 'El stock no puede ser negativo',
        'cost_unit.required' => 'El costo es obligatorio',
        'cost_unit.min'      => 'El costo debe ser mayor a $0.00',
        'margin.max'         => 'El margen debe ser menor a 100%',
        'list_price.min'     => 'No se pudo calcular un precio válido. Verifica costo y margen.',
        'category_id.required' => 'Debes seleccionar una categoría',
        'category_id.exists' => 'La categoría seleccionada no existe',
        'image_url.image'    => 'El archivo debe ser una imagen',
        'image_url.mimes'    => 'Formatos permitidos: JPG, PNG, WEBP',
        'image_url.max'      => 'La imagen no puede superar 2MB',
    ];

    public function createProduct()
    {
        // 1) Recalcular precio desde costo + margen (autoridad server-side)
        $this->calculatePrice();

        // 2) Validar que el cálculo produjo un precio válido
        if ($this->list_price <= 0) {
            $this->addError('cost_unit', 'No se pudo calcular el precio. Verifica costo y margen.');
            return;
        }

        // 3) Validar todas las reglas
        $this->validate();

        try {
            // 4) Subir imagen (con try-catch)
            $image_path = null;
            if ($this->image_url) {
                $image_path = $this->image_url->store('products', 'public');
            }

            // 5) Calcular TODOS los campos derivados (nunca confiar en el frontend)
            $stock  = (int) $this->stock;
            $cost   = (float) $this->cost_unit;
            $price  = (float) $this->list_price;
            $margin = (float) $this->margin;

            $totalValue       = round($stock * $cost, 2);
            $potencialRevenue = round($stock * $price, 2);
            $potencialProfit  = round($potencialRevenue - $totalValue, 2);
            $markup           = $cost > 0
                ? round((($price - $cost) / $cost) * 100, 2)
                : 0;

            // 6) Crear producto
            $p = Product::create([
                'name'              => trim($this->name),
                'description'       => $this->description,
                'active'            => $this->active,
                'image_url'         => $image_path,
                'sku'               => $this->sku ?: null,
                'barcode'           => $this->barcode ?: null,
                'stock'             => $stock,
                'min_stock'         => $this->min_stock ?? 10, // ← fix: ?? en vez de ?:
                'list_price'        => $price,
                'cost_unit'         => $cost,
                'total_value'       => $totalValue,
                'potencial_revenue' => $potencialRevenue,
                'potencial_profit'  => $potencialProfit,
                'profit_margin'     => $margin,
                'markup'            => $markup,
                'warehouse_id'      => $this->warehouse_id ?: null,
                'category_id'       => $this->category_id,
                'variant_id'        => $this->variant_id ?: null,
                'vendor_id'         => $this->vendor_id ?: null,
            ]);

            // 7) Registrar movimiento de stock inicial
            $p->updateStock(
                $stock,
                'ajuste',
                'Stock iniciado desde agregar producto por usuario: ' . auth()->user()->name
            );

            $this->dispatch('productAdded');
            $this->resetForm();
            $this->closeModal();

            $this->dispatch('swal', [
                'title' => __('store.producto_agregado'),
                'html'  => "Precio: <strong>$" . number_format($price, 2) . "</strong><br>"
                    . "Margen: <strong>" . number_format($margin, 2) . "%</strong>",
                'icon'  => 'success',
                'timer' => 3000,
            ]);

        } catch (\Exception $e) {
            Log::error('Error creando producto: ' . $e->getMessage());
            $this->dispatch('swal', [
                'title' => 'Error al guardar',
                'text'  => 'No se pudo crear el producto. Intenta de nuevo.',
                'icon'  => 'error',
                'timer' => 4000,
            ]);
        }
    }

    protected function resetForm()
    {
        $this->reset([
            'name', 'description', 'sku', 'image_url', 'barcode', 'active',
            'stock', 'min_stock', 'list_price', 'cost_unit', 'total_value',
            'potencial_revenue', 'potencial_profit', 'profit_margin', 'markup',
            'warehouse_id', 'category_id', 'variant_id', 'vendor_id',
        ]);
        $this->cost_unit = 0;
        $this->list_price = 0;
        $this->margin = self::DEFAULT_MARGIN;
        $this->active = false;
        $this->rand++;
    }

    public $rand = 0;

    public function render()
    {
        return view('livewire.add-product', [
            'warehouses' => Warehouse::all(),
            'variants'   => Variant::all(),
            'vendors'    => Vendor::all(),
            'categories' => Category::all(),
        ]);
    }
}
