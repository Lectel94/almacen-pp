<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReplacements;
use App\Services\AuditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class OrderReplacements extends Component

{
    public $order;
    public $replacements = [];
    public $showForm = false;
    public $selectedProduct;
    public $replacementProduct;
    public $quantity = 1;
    public $reason = '';
    public $confirmingDeletion = false;
    public $replacementToDelete;

    public function mount($orderId)
    {
        $this->order = Order::with(['orderDetails.product', 'productReplacements'])->findOrFail($orderId);
        $this->replacements = $this->order->productReplacements;
    }

    public function startReplacement($productId)
    {
        $this->selectedProduct = $this->order->orderDetails->firstWhere('product_id', $productId);
        $this->showForm = true;
    }



    public function submitReplacement()
    {
        $this->validate([
            'replacementProduct' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1|max:'.$this->selectedProduct->quantity,
            'reason' => 'required|string',
        ]);

        $auditService = new AuditService();
        $product = Product::find($this->replacementProduct);

        try {
            if ($product->stock >= $this->quantity) {
                // Capturar stock antes del cambio
                $oldStock = $product->stock;

                // Crear el reemplazo
                $replacement = ProductReplacements::create([
                    'order_id' => $this->order->id,
                    'original_product_id' => $this->selectedProduct->product_id,
                    'replacement_product_id' => $this->replacementProduct,
                    'quantity' => $this->quantity,
                    'reason' => $this->reason,
                ]);

                // Actualizar stock
                $product->updateStock($this->quantity, 'salida', 'Repuesto por: '.Auth::user()->name.' Orden: '.$this->order->number.' Motivo: '.$this->reason);

                // ========== AUDITORÍA ==========

                // 1. Auditoría del reemplazo creado
                $auditService->logProductReplacement(
                    replacement: $replacement,
                    order: $this->order,
                    originalProduct: $this->selectedProduct->product,
                    replacementProduct: $product,

                );





                $this->resetForm();

                // Actualizar reemplazos y generar PDF
                $this->replacements = $this->order->fresh()->productReplacements;
                $this->order->PDFGenerate();

                $this->dispatch('swal', [
                    'title' => __('store.replacement_created_success'),
                    'icon' => 'success',
                    'timer' => 3000,
                ]);

            } else {
                // Auditoría de error por stock insuficiente
                $auditService->logReplacementError(
                    order: $this->order,
                    originalProduct: $this->selectedProduct->product,
                    replacementProduct: $product,
                    quantity: $this->quantity,
                    reason: $this->reason,
                    errorMessage: 'Stock insuficiente para el producto de reemplazo',
                    description: "Stock insuficiente para reemplazo en orden #{$this->order->number}"
                );

                $this->dispatch('swal', [
                    'title' => __('store.no_stock_productos_agregados'),
                    'icon' => 'warning',
                    'timer' => 5000,
                ]);
            }

        } catch (\Exception $e) {
            // Auditoría de error general
            $auditService->logReplacementError(
                order: $this->order,
                originalProduct: $this->selectedProduct->product,
                replacementProduct: $product,
                quantity: $this->quantity,
                reason: $this->reason,
                errorMessage: $e->getMessage(),
                description: "Error al procesar reemplazo en orden #{$this->order->number}"
            );

            $this->dispatch('swal', [
                'title' => __('store.error_creating_replacement') . $e->getMessage(),
                'icon' => 'error',
                'timer' => 5000,
            ]);
        }
    }

    public function resetForm()
    {
        $this->showForm = false;
        $this->selectedProduct = null;
        $this->replacementProduct = null;
        $this->quantity = 1;
        $this->reason = '';
    }

    // Agrega estos métodos
    public function confirmDelete($replacementId)
    {
        $this->confirmingDeletion = true;
        $this->replacementToDelete = $replacementId;
    }

    public function deleteReplacement()
    {
        // Aquí asumo que tienes un modelo Replacement
        $aux=ProductReplacements::find($this->replacementToDelete);
        $product=$aux->replacement_product;
        $product->updateStock($aux->quantity, 'entrada', 'Repuesto eliminado por: '.Auth::user()->name.' Orden: '.(Order::find($this->order->id) ? Order::find($this->order->id)->number : null). ' Motivo: '.($aux->reason ? $aux->reason : ''));
        $aux->delete();

        // Resetear las propiedades
        $this->confirmingDeletion = false;
        $this->replacementToDelete = null;


        $this->replacements = $this->order->fresh()->productReplacements;
        Order::find($this->order->id)->PDFGenerate();

        // Opcional: Mostrar un mensaje de éxito
        session()->flash('message', 'Reposición eliminada correctamente');
    }

    public function render()
    {
        $availableProducts = Product::where('stock', '>', 0)
            ->when($this->selectedProduct, function($query) {
                $query->where('id',  $this->selectedProduct->product_id);
            })
            ->get();

        return view('livewire.order-replacements', [
            'availableProducts' => $availableProducts,
        ]);
    }
}


