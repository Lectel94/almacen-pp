<?php

namespace App\Livewire;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\User;
use App\Services\AuditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class AdminEditOrder extends Component
{

    public $orderId;                     // ID de la orden
    public $orderNumber;                 // Número de la orden
    public $userId;                      // ID del usuario asociado
    public $total = 0;
    public $subtotal = 0;
    public $cartItemsAux = [];
    public $orderDetails = [];
    public $originalOrderDetails = [];
    public $showAddProductModal = false;
    public $newProductId = null; // o 0       // Detalles de productos en la orden
    public $searchProduct = '';

    public $couponCode;       // Código del cupón
    public $discountAmount = 0; // Monto del descuento
    public $appliedCoupon = null; // Objeto del cupón aplicado

    public $lastEdit=null;

    public function mount()
    {
       $this->loadCart();
       $this->loadOrder();
       $this->getTotalProperty();
    }

    public function SelectProduct(){
        Log::info("Selected product changed to: " . $this->newProductId);
    }

    public function loadOrder()
    {
        $order = Order::find($this->orderId);
        $this->lastEdit=$order->updated_at;
        if ($order && $order->coupon_code) {
            // Obtener el cupón por código
            $coupon = Coupon::where('code', $order->coupon_code)->first();
            if ($coupon) {
                $this->appliedCoupon = $coupon;
                $this->couponCode = $coupon->code;
                $this->discountAmount = $order->discount_amount ?? 0; // Si tienes ese campo
            }
        }
    }



    public function getFilteredProductsProperty()
    {
        return Product::where('name', 'like', '%'.$this->searchProduct.'%')->get();
    }

    public function loadCart()
    {
        $this->orderNumber = session('order_number');
        $this->userId = session('user_id');
        $this->orderId = session('order_id'); // opcional

        // Validación de permisos para Vendedor restringido
        if ($this->orderId) {
            $order = Order::find($this->orderId);
            $authUser = auth()->user();

            if (
                $order
                && $authUser->isRestrictedVendedor()
                && $order->user_id !== null
            ) {
                $cliente = \App\Models\User::find($order->user_id);
                if (!$cliente || $cliente->vendedor_id !== $authUser->id) {
                    session()->flash('error', __('No tienes permiso para editar esta orden'));
                    $this->redirectRoute('admin-order');
                    return;
                }
            }
        }

        $cartSession = session()->get('cart', []);
        $this->cartItemsAux = [];
        $this->orderDetails = []; // limpiar antes de cargar


        foreach ($cartSession as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                // Guardar en cartItemsAux
                $this->cartItemsAux[$product->id] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                ];
                // Preparar los detalles para presentarlos en la vista
                $this->orderDetails[] = [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'unit_price' => $item['unit_price'],
                    'custom_price' => $item['unit_price'], // por ahora igual
                    'quantity' => $item['quantity'],
                ];

                // Preparar los detalles para presentarlos en la vista
                $this->originalOrderDetails[] = [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'unit_price' => $item['unit_price'],
                    'custom_price' => $item['unit_price'], // por ahora igual
                    'quantity' => $item['quantity'],
                ];
            }
        }
    }


    public function updateTotal()
    {
        $this->subtotal = collect($this->orderDetails)->sum(function($item) {
            return $item['custom_price'] * $item['quantity'];
        });



        $this->total = $this->subtotal - $this->discountAmount;
    }

    public function PrecioProductoParaUsuario(Product $product)
    {
        if (!$this->userId) {
            return $product->list_price;
        }
        $user = User::find($this->userId);
        if ($user) {
            return $product->precioParaUsuario($user);
        }
        return $product->list_price;
    }

    public function getTotalProperty()
    {
        $this->subtotal= collect($this->orderDetails)->sum(function($item) {
            return $item['custom_price'] * $item['quantity'];
        });

        $this->total = $this->subtotal - $this->discountAmount;
    }

    public function changePrice($index, $value)
    {
        $newPrice = floatval($value);
        if (isset($this->orderDetails[$index])) {
            $this->orderDetails[$index]['custom_price'] = $newPrice;

            $this->updateTotal();
            if($this->appliedCoupon!=null){
                $this->applyCoupon();
            }
        }
    }


    public function updateQuantity($index, $newQuantity)
    {
        $item = $this->orderDetails[$index];
        $product = Product::find($item['product_id']);

        $oldQuantity = $item['quantity'];
        if($newQuantity ==null){
            $newQuantity=0;
        }
        $delta = $newQuantity - $oldQuantity;

        // No modificar stock aquí, solo actualizar la cantidad
        $this->orderDetails[$index]['quantity'] = $newQuantity;


        $this->updateTotal();
       if($this->appliedCoupon!=null){
                $this->applyCoupon();
            }
    }

    public function addProduct() {
        $product = Product::find($this->newProductId);
        if (!$product || $product->stock <= 0) {
            session()->flash('error', __('store.no_hay_stock'));
            return;
        }


        // Busca el índice del producto en la edición actual
                $index = array_search($this->newProductId, array_column($this->originalOrderDetails, 'product_id'));
                $index2 = array_search($this->newProductId, array_column($this->orderDetails, 'product_id'));

                if ($index !== false || $index2 != false) {
                    $this->dispatch('swal', [
                            'title' => __('store.ya_esta_en_orden'),
                            'icon' => 'warning',
                            'timer' => 5000,
                        ]);
                        return;

                }else{

                    // Agregar producto a la orden sin modificar stock
                        $this->orderDetails[] = [
                            'product_id' => $product->id,
                            'name' => $product->name,
                            'unit_price' => $this->PrecioProductoParaUsuario($product),
                            'custom_price' => $this->PrecioProductoParaUsuario($product),
                            'quantity' => 1,
                        ];

                        // Limpiar selección y cerrar modal
                        $this->newProductId = null;
                        $this->showAddProductModal = false;

                        $this->updateTotal();
                        if($this->appliedCoupon!=null){
                                $this->applyCoupon();
                            }


                }


    }


    public function removeProduct($index)
    {
        // Solo eliminar del array; no modificar stock aquí
        unset($this->orderDetails[$index]);
        $this->orderDetails = array_values($this->orderDetails);

        $this->updateTotal();
        if($this->appliedCoupon!=null){
                $this->applyCoupon();
            }
    }

    // Método para aplicar un cupón
    public function applyCoupon()
    {
        $coupon = Coupon::where('code', trim($this->couponCode))
            ->where(function($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>=', now());
            })->first();


        if ($coupon) {
            $this->appliedCoupon = $coupon;

            if ($coupon->is_percentage) {
                $this->discountAmount = ($this->subtotal * $coupon->discount_amount) / 100;
            } else {
                $this->discountAmount = $coupon->discount_amount;
            }

            // Guardar en sesión
            session()->put('coupon_discount', [
                'code' => $coupon->code,
                'amount' => $this->discountAmount,
                'is_percentage' => $coupon->is_percentage,
            ]);
        } else {
            session()->flash('error', __('store.cupon_incorrecto'));
            $this->discountAmount = 0;
            $this->appliedCoupon = null;
            session()->forget('coupon_discount');
        }
        $this->updateTotal();
    }
    // Método para quitar el cupón
    public function removeCoupon()
    {
        $this->couponCode = '';
        $this->discountAmount = 0;
        $this->appliedCoupon = null;
        session()->forget('coupon_discount');
        $this->updateTotal();
    }





    public function confirmarOrden()
    {
        // Comienza una transacción para asegurar integridad
        DB::beginTransaction();

        try {
            $auditService = new AuditService();
            $order = Order::find($this->orderId);

            if (!$order) {
                $this->dispatch('swal', [
                    'title' => __('store.orden_no_encontrada'),
                    'icon' => 'warning',
                    'timer' => 5000,
                ]);
                DB::rollBack();
                return;
            }

            // Validación de permisos para Vendedor restringido
            if (auth()->user()->isRestrictedVendedor()) {
                $cliente = \App\Models\User::find($order->user_id);
                if (!$cliente || $cliente->vendedor_id !== auth()->id()) {
                    $this->dispatch('swal', [
                        'title' => __('No tienes permiso para editar esta orden'),
                        'icon' => 'error',
                        'timer' => 4000,
                    ]);
                    DB::rollBack();
                    return;
                }
            }

            if ($order->updated_at != $this->lastEdit) {
                $this->dispatch('swal-edit-same', [
                    'title' => __('store.order_edited_by_other_user'),
                    'icon' => 'warning',
                    'timer' => 10000,
                ]);
                DB::rollBack();
                Log::info("La orden fue modificada por otro usuario mientras editabas. Serás redirigido al listado de órdenes e intenta nuevamente si es necesario." );
                return;
            }



            // Guardar el estado original de la orden para auditoría
            $oldOrderData = [
                'total' => $order->total,
                'coupon_code' => $order->coupon_code,
                'discount_amount' => $order->discount_amount,
                'order_details' => $order->orderDetails->map(function($detail) {
                    return [
                        'product_id' => $detail->product_id,
                        'product_name' => $detail->product->name ?? 'N/A',
                        'quantity' => $detail->quantity,
                        'unit_price' => $detail->unit_price,
                        'total_price' => $detail->total_price
                    ];
                })->toArray()
            ];

            $stockChanges = []; // Para registrar cambios de stock

            // Realiza la actualización de stock basada en diferencias
            foreach ($this->originalOrderDetails as $originalItem) {
                $productoId = $originalItem['product_id'];
                $cantidadOriginal = $originalItem['quantity'];

                // Busca el índice del producto en la edición actual
                $index = array_search($productoId, array_column($this->orderDetails, 'product_id'));

                if ($index !== false) {
                    // Producto todavía en la orden
                    $nuevoItem = $this->orderDetails[$index];
                    $cantidadNueva = $nuevoItem['quantity'];

                    if ($cantidadNueva > $cantidadOriginal) {
                        // Aumentó cantidad → rebajar stock en la diferencia
                        $diferencia = $cantidadNueva - $cantidadOriginal;
                        $product = Product::find($productoId);
                        if ($product->stock >= $diferencia) {
                            $product->updateStock($diferencia, 'salida', 'Editada por: '.Auth::user()->name.' Orden: '.($order->number). ' Usuario: '.($order->user->name ?? 'N/A'));

                            // Registrar cambio de stock
                            $stockChanges[] = [
                                'product_id' => $productoId,
                                'product_name' => $product->name,
                                'type' => 'decrement',
                                'quantity' => $diferencia,
                                'reason' => 'Aumento de cantidad en orden editada'
                            ];
                        } else {
                            $this->dispatch('swal', [
                                'title' => __('store.no_suficiente_stock'),
                                'icon' => 'warning',
                                'timer' => 5000,
                            ]);
                            DB::rollBack();
                            return;
                        }
                    } elseif ($cantidadNueva < $cantidadOriginal) {
                        // Disminuyó cantidad → devolver stock
                        $diferencia = $cantidadOriginal - $cantidadNueva;
                        $product = Product::find($productoId);
                        $product->updateStock($diferencia, 'devolucion', 'Editada por: '.Auth::user()->name.' Orden: '.($order->number). ' Usuario: '.($order->user->name ?? 'N/A'));

                        // Registrar cambio de stock
                        $stockChanges[] = [
                            'product_id' => $productoId,
                            'product_name' => $product->name,
                            'type' => 'increment',
                            'quantity' => $diferencia,
                            'reason' => 'Disminución de cantidad en orden editada'
                        ];
                    }
                    // Si son iguales, no hacer nada
                } else {
                    // Producto eliminado → devolver stock
                    $product = Product::find($productoId);
                    $product->updateStock($cantidadOriginal, 'devolucion', 'Editada por: '.Auth::user()->name.' Orden: '.($order->number). ' Usuario: '.($order->user->name ?? 'N/A'));

                    // Registrar cambio de stock
                    $stockChanges[] = [
                        'product_id' => $productoId,
                        'product_name' => $product->name,
                        'type' => 'increment',
                        'quantity' => $cantidadOriginal,
                        'reason' => 'Producto eliminado de orden editada'
                    ];
                }
            }

            // Agregar los nuevos productos que fueron añadidos
            foreach ($this->orderDetails as $item) {
                $productoId = $item['product_id'];
                $cantidad = $item['quantity'];

                // Ver si este producto ya existía en la orden original
                $existe = false;
                foreach ($this->originalOrderDetails as $origItem) {
                    if ($origItem['product_id'] == $productoId) {
                        $existe = true;
                        break;
                    }
                }

                if (!$existe) {
                    // Nuevo producto en la orden, rebajar stock
                    $product = Product::find($productoId);
                    if ($product->stock >= $cantidad) {
                        $product->updateStock($cantidad, 'salida', 'Editada por: '.Auth::user()->name.' Orden: '.($order->number). ' Usuario: '.($order->user->name ?? 'N/A'));

                        // Registrar cambio de stock
                        $stockChanges[] = [
                            'product_id' => $productoId,
                            'product_name' => $product->name,
                            'type' => 'decrement',
                            'quantity' => $cantidad,
                            'reason' => 'Nuevo producto agregado a orden editada'
                        ];
                    } else {
                        $this->dispatch('swal', [
                            'title' => __('store.no_stock_productos_agregados'),
                            'icon' => 'warning',
                            'timer' => 5000,
                        ]);
                        DB::rollBack();
                        return;
                    }
                }
            }

            // Guardar datos antes de actualizar para auditoría
            $oldTotal = $order->total;
            $oldCoupon = $order->coupon_code;
            $oldDiscount = $order->discount_amount;

            // Actualizar datos básicos de la orden
            $order->total = $this->total;
            $order->coupon_code = $this->appliedCoupon ? $this->appliedCoupon->code : null;
            $order->discount_amount = $this->discountAmount;

            $order->save();

            // ✅ NUEVO: Capturar costos históricos ANTES de eliminar los detalles
            $originalCosts = [];
            foreach ($order->orderDetails as $detail) {
                $originalCosts[$detail->product_id] = [
                    'cost_unit'  => $detail->cost_unit,
                    'cost_total' => $detail->cost_total,
                ];
            }

            // Elimina los detalles existentes
            $order->orderDetails()->delete();

            // Crear nuevos detalles y preparar datos para auditoría
            $newOrderDetails = [];
            foreach ($this->orderDetails as $item) {
                $product = Product::find($item['product_id']);
                $quantity = $item['quantity'];

                // ✅ Costo histórico:
                //   - Si el producto ya existía → mantener el costo original
                //   - Si es nuevo → usar el costo actual del producto
                if (isset($originalCosts[$item['product_id']])
                    && $originalCosts[$item['product_id']]['cost_unit'] !== null) {
                    $costUnit = (float) $originalCosts[$item['product_id']]['cost_unit'];
                } else {
                    $costUnit = (float) ($product->cost_unit ?? 0);
                }

                $detail = $order->orderDetails()->create([
                    'product_id'  => $item['product_id'],
                    'quantity'    => $quantity,
                    'unit_price'  => number_format($item['custom_price'], 2, '.', ''),
                    'total_price' => number_format($item['custom_price'] * $quantity, 2, '.', ''),

                    // ✅ Costo histórico
                    'cost_unit'   => $costUnit,
                    'cost_total'  => $costUnit * $quantity,
                ]);

                $newOrderDetails[] = [
                    'product_id'   => $item['product_id'],
                    'product_name' => $product->name ?? 'N/A',
                    'quantity'     => $quantity,
                    'unit_price'   => $item['custom_price'],
                    'total_price'  => $item['custom_price'] * $quantity,
                    'cost_unit'    => $costUnit,
                    'cost_total'   => $costUnit * $quantity,
                ];
            }

            DB::commit();

            // Preparar datos para auditoría después del commit
            $newOrderData = [
                'total' => $order->total,
                'coupon_code' => $order->coupon_code,
                'discount_amount' => $order->discount_amount,
                'order_details' => $newOrderDetails
            ];

            // Registrar auditoría de la orden
            $auditService->logAction(
                action: 'ORDER_UPDATED',
                model: $order,
                description: "Orden #{$order->number} editada por " . Auth::user()->name,
                oldValues: [
                    'order_data' => $oldOrderData,
                    'changes_summary' => [
                        'total_change' => $newOrderData['total'] - $oldOrderData['total'],
                        'items_added' => count($newOrderData['order_details']) - count($oldOrderData['order_details']),
                        'stock_changes' => $stockChanges
                    ]
                ],
                newValues: [
                    'order_data' => $newOrderData,
                    'editor' => Auth::user()->name,
                    'edited_at' => now()->toDateTimeString()
                ]
            );

            // Actualizar la factura
            $invoice = $order->invoice;
            $invoice->total_amount = $order->total;
            $invoice->coupon_code = $order->coupon_code ?? null;
            $invoice->save();

            // Generar PDF
            $pdf = Pdf::loadView('Invoice.pdf', compact('invoice'));
            $pdfPath = 'invoices/invo_'.$order->number.'.pdf';
            Storage::put($pdfPath, $pdf->output());

            $invoice->pdf_path = $pdfPath;
            $invoice->mail_send = false;
            $invoice->save();

            // Auditoría específica para la factura
            $auditService->logAction(
                action: 'INVOICE_UPDATED',
                model: $invoice,
                description: "Factura de orden #{$order->number} actualizada",
                oldValues: [
                    'total_amount' => $invoice->getOriginal('total_amount'),
                    'coupon_code' => $invoice->getOriginal('coupon_code')
                ],
                newValues: [
                    'total_amount' => $invoice->total_amount,
                    'coupon_code' => $invoice->coupon_code,
                    'pdf_generated' => true
                ]
            );

            $this->dispatch('swal-redirect', [
                'title' => __('store.orden_actualizada'),
                'icon' => 'success',
                'timer' => 3000,
            ]);

            session()->forget('order_number');
            session()->forget('user_id');
            session()->forget('order_id');
            session()->forget('cart');
            session()->forget('coupon_discount');

        } catch (\Exception $e) {
            DB::rollBack();

            // Registrar error en auditoría
            if (isset($auditService)) {
                $auditService->logAction(
                    action: 'ORDER_UPDATE_FAILED',
                    description: "Error al editar orden #{$this->orderId}: " . $e->getMessage(),
                    oldValues: ['error' => $e->getMessage()],
                    newValues: ['rollback' => true]
                );
            }

            $this->dispatch('swal', [
                'title' => __('store.error_al_confirmar') . $e->getMessage(),
                'icon' => 'warning',
                'timer' => 5000,
            ]);
        }
    }




    public function render()
    {
        $products = Product::all();
        // Filtrar solo productos active
        $products->where('active', 1);

        // Filtrar solo productos con stock > 0
        $products->where('stock', '>', 0);

        return view('livewire.admin-edit-order', [
            'orderDetails' => $this->orderDetails,
            'products' => $products,
        ]);
    }

}
