<?php
// app/Livewire/EditProduct.php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\Variant;
use App\Models\Vendor;
use App\Models\Warehouse;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Log;

class EditProduct extends Component
{
    use WithFileUploads;

    public $showModalEdit = false;
    public $productId = null;

    public $name, $description, $sku, $barcode, $stock, $min_stock;
    public $list_price = 0, $cost_unit = 0;
    public $total_value = 0, $potencial_revenue = 0, $potencial_profit = 0;
    public $profit_margin = 0, $markup = 0;
    public $warehouse_id, $category_id, $variant_id, $vendor_id;
    public $image_url;
    public $rand = 0;

    public $margin = 15;

    public $warehouses = [];
    public $variants = [];
    public $vendors = [];
    public $categories = [];
    public $active = false;

    const DEFAULT_MARGIN = 15;

    public function mount()
    {
        $this->warehouses = Warehouse::all();
        $this->variants   = Variant::all();
        $this->vendors    = Vendor::all();
        $this->categories = Category::all();
    }

    #[\Livewire\Attributes\On('edit-product')]
    public function open($data)
    {
        $this->resetErrorBag();
        $this->productId = $data['id'];
        $product = Product::find($data['id']);

        if (!$product) {
            return;
        }

        // Cargar datos básicos
        $this->name        = $product->name;
        $this->description = $product->description;
        $this->active      = (bool) $product->active;
        $this->sku         = $product->sku;
        $this->barcode     = $product->barcode;
        $this->stock       = $product->stock;
        $this->min_stock   = $product->min_stock;
        $this->warehouse_id = $product->warehouse_id;
        $this->category_id  = $product->category_id;
        $this->variant_id   = $product->variant_id;
        $this->vendor_id    = $product->vendor_id;

        // Cargar datos financieros
        $this->cost_unit  = (float) ($product->cost_unit ?? 0);
        $this->list_price = (float) ($product->list_price ?? 0);

        // Calcular margen real
        $price = $this->list_price;
        $cost  = $this->cost_unit;

        if ($cost > 0 && $price > $cost) {
            // Margen real del producto
            $this->margin = round((($price - $cost) / $price) * 100, 2);
        } elseif ($cost > 0) {
            // Costo existe pero precio inválido → usar default
            $this->margin = self::DEFAULT_MARGIN;
        } else {
            // Sin costo → no se puede calcular
            $this->margin = 0;
        }

        $this->showModalEdit = true;
    }

    public function close()
    {
        $this->showModalEdit = false;
        $this->reset([
            'name', 'description', 'sku', 'image_url', 'active', 'barcode',
            'stock', 'min_stock', 'list_price', 'cost_unit', 'total_value',
            'potencial_revenue', 'potencial_profit', 'profit_margin', 'markup',
            'warehouse_id', 'category_id', 'variant_id', 'vendor_id',
        ]);
        $this->cost_unit  = 0;
        $this->list_price = 0;
        $this->margin     = self::DEFAULT_MARGIN;
        $this->rand++;
        $this->productId = null;
        $this->resetErrorBag();
    }

    public function updated($field)
    {
        if (in_array($field, ['cost_unit', 'margin'])) {
            $this->calculatePrice();
        }
    }

    public function calculatePrice()
    {
        $cost   = (float) $this->cost_unit;
        $margin = (float) $this->margin;

        if ($cost > 0 && $margin >= 0 && $margin < 100) {
            $this->list_price = round($cost / (1 - $margin / 100), 2);
            $this->markup     = round((($this->list_price - $cost) / $cost) * 100, 2);
            $this->profit_margin = $margin;
        } elseif ($cost <= 0) {
            $this->list_price    = 0;
            $this->markup        = 0;
            $this->profit_margin = 0;
        }
    }

    protected $rules = [
        'name'          => 'required|string|min:2|max:255',
        'description'   => 'nullable|string|max:2000',
        'active'        => 'boolean',
        'image_url'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'sku'           => 'nullable|string|max:100',
        'barcode'       => 'nullable|string|max:100',
        'stock'         => 'required|integer|min:0|max:999999',
        'min_stock'     => 'nullable|integer|min:0|max:999999',
        'cost_unit'     => 'required|numeric|min:0.01|max:999999',
        'margin'        => 'required|numeric|min:0|max:99',
        'list_price'    => 'required|numeric|min:0.01|max:999999',
        'warehouse_id'  => 'nullable|exists:warehouses,id',
        'category_id'   => 'required|exists:categories,id',
        'variant_id'    => 'nullable|exists:variants,id',
        'vendor_id'     => 'nullable|exists:vendors,id',
    ];

    protected $messages = [
        'name.required'      => 'El nombre del producto es obligatorio',
        'name.min'           => 'El nombre debe tener al menos 2 caracteres',
        'stock.required'     => 'El stock es obligatorio',
        'stock.min'          => 'El stock no puede ser negativo',
        'cost_unit.required' => 'El costo es obligatorio',
        'cost_unit.min'      => 'El costo debe ser mayor a $0.00',
        'margin.max'         => 'El margen debe ser menor a 100%',
        'list_price.min'     => 'No se pudo calcular un precio válido',
        'category_id.required' => 'Debes seleccionar una categoría',
        'category_id.exists' => 'La categoría seleccionada no existe',
        'image_url.image'    => 'El archivo debe ser una imagen',
        'image_url.mimes'    => 'Formatos permitidos: JPG, PNG, WEBP',
        'image_url.max'      => 'La imagen no puede superar 2MB',
    ];

    public function updateProduct()
    {
        // 1) Recalcular precio desde costo + margen
        $this->calculatePrice();

        if ($this->list_price <= 0) {
            $this->addError('cost_unit', 'No se pudo calcular el precio. Verifica costo y margen.');
            return;
        }

        $this->validate();

        $product = Product::find($this->productId);
        if (!$product) {
            $this->dispatch('swal', [
                'title' => 'Producto no encontrado',
                'icon'  => 'error',
                'timer' => 3000,
            ]);
            return;
        }

        try {
            $image_path = $product->image_url;
            if ($this->image_url) {
                $image_path = $this->image_url->store('products', 'public');
                Log::info('Imagen actualizada para producto ' . $this->productId);
            }

            // Calcular TODOS los derivados server-side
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

            $stockChanged = (int) $product->stock !== $stock;

            $product->update([
                'name'              => trim($this->name),
                'description'       => $this->description,
                'active'            => $this->active,
                'image_url'         => $image_path,
                'sku'               => $this->sku ?: null,
                'barcode'           => $this->barcode ?: null,
                'stock'             => $stock,
                'min_stock'         => $this->min_stock ?? 10,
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

            // Solo registrar movimiento si el stock cambió
            if ($stockChanged) {
                $product->updateStock(
                    $stock,
                    'ajuste',
                    'Stock editado desde el Modal en el apartado Productos por usuario: ' . auth()->user()->name
                );
            }

            $this->close();
            $this->dispatch('productEdited');

            $this->dispatch('swal', [
                'title' => __('store.edited'),
                'html'  => "Precio: <strong>$" . number_format($price, 2) . "</strong><br>"
                    . "Margen: <strong>" . number_format($margin, 2) . "%</strong>",
                'icon'  => 'success',
                'timer' => 3000,
            ]);

        } catch (\Exception $e) {
            Log::error('Error editando producto: ' . $e->getMessage());
            $this->dispatch('swal', [
                'title' => 'Error al guardar',
                'text'  => 'No se pudo actualizar el producto. Intenta de nuevo.',
                'icon'  => 'error',
                'timer' => 4000,
            ]);
        }
    }

    public function render()
    {
        return view('livewire.edit-product', [
            'warehouses' => $this->warehouses,
            'variants'   => $this->variants,
            'vendors'    => $this->vendors,
            'categories' => $this->categories,
        ]);
    }
}
