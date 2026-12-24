<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class EditOrder extends Component
{

    use WithPagination;

    // Campos del formulario
    public $firstName, $lastName, $companyName, $address, $city, $country, $postcode, $mobile, $email;
    public $notes = '';

    public $orderId;                    // ID de la orden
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

    public $categories;
    public $activeCategoryId = null; // null para todas


    public function mount($orderId)
    {

        try {
        $this->orderId = decrypt($orderId);

        $this->loadOrder();
        $this->getTotalProperty();
        $this->categories = Category::whereHas('products', function($q) {
            $q->where('stock', '>', 0)
            ->where('active', true); // o ->where('active', 1) si usas entero
        })->get();
            // Ahora puedes usar $orderId para buscar en la base, etc.
            // Ejemplo:
            // $order = Order::find($orderId);
            // ...resto del código...
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            $this->dispatch('swal_no_modif', [
                'title' => __('store.ordennoencontrado'),
                'icon' => 'warning',
                'timer' => 5000,
            ]);
            return;
        }




    }

    public function selectCategory($categoryId)
    {
        $this->activeCategoryId = $categoryId;
        $this->searchProduct='';

        $this->resetPage();

    }



    public function getFilteredProductsProperty()
    {

         $productsQuery = Product::query();

        // Filtrar por categoría seleccionada
        if ($this->activeCategoryId) {
            $productsQuery->whereHas('category', function ($q) {
                $q->where('id', $this->activeCategoryId);
            });
        }

        // Agregar filtro por búsqueda
        if ($this->searchProduct) {
            $productsQuery->where('name', 'like', '%' . $this->searchProduct . '%');
        }

        // Filtrar solo productos active
        $productsQuery->where('active', 1);

        // Filtrar solo productos con stock > 0
        $productsQuery->where('stock', '>', 0);



        return $productsQuery->paginate(8);

        /* return Product::query()
            ->when($this->searchProduct, function ($query) {
                $query->where('name', 'like', '%' . $this->searchProduct . '%');
            })
            ->when($this->activeCategoryId, function ($query) {
                $query->where('category_id', $this->activeCategoryId);
            })
            ->get(); */

    }

     /* public function getFilteredProductsProperty()
    {
        return Product::where('name', 'like', '%'.$this->searchProduct.'%')->get();
    } */

    public function SelectProduct(){
        Log::info("Selected product changed to: " . $this->newProductId);
    }

    public function loadOrder()
    {
        $order = Order::find($this->orderId);
        if ($order->status->description !== 'Pending') {
            $this->dispatch('swal_no_modif', [
                'title' => __('store.orden_no_status_pendiente'),
                'icon' => 'warning',
                'timer' => 5000,
            ]);
            return;
        }
        if($order){
            $this->firstName = $order->first_name ?? '';
            $this->lastName = $order->last_name ?? '';
            $this->email = $order->email ?? '';
            $this->address = $order->address ?? '';
            $this->city = $order->city ?? '';
            $this->country = $order->country ?? '';
            $this->postcode = $order->postcode ?? '';
            $this->mobile = $order->mobile ?? '';
            $this->companyName = $order->company_name ?? '';
            $this->notes = $order->notes ?? '';
        }
        if ($order && $order->coupon_code) {
            // Obtener el cupón por código
            $coupon = Coupon::where('code', $order->coupon_code)->first();
            if ($coupon) {
                $this->appliedCoupon = $coupon;
                $this->couponCode = $coupon->code;
                $this->discountAmount = $order->discount_amount ?? 0; // Si tienes ese campo
            }
        }

        $this->loadCart($order->id);
    }





    public function loadCart($id)
    {
        $order=Order::find($id);
        $this->orderNumber = $order->number;
        $this->userId = $order->user->id;



        $this->orderDetails = []; // limpiar antes de cargar


        foreach ($order->orderDetails as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {

                // Preparar los detalles para presentarlos en la vista
                $this->orderDetails[] = [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'unit_price' => $item['unit_price'],

                    'quantity' => $item['quantity'],
                ];

                // Preparar los detalles para presentarlos en la vista
                $this->originalOrderDetails[] = [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'unit_price' => $item['unit_price'],

                    'quantity' => $item['quantity'],
                ];
            }
        }
    }


    public function updateTotal()
    {
        $this->subtotal = collect($this->orderDetails)->sum(function($item) {
            return $item['unit_price'] * $item['quantity'];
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
            return $item['unit_price'] * $item['quantity'];
        });

        $this->total = $this->subtotal - $this->discountAmount;
    }

    public function changePrice($index, $value)
    {
        $newPrice = floatval($value);
        if (isset($this->orderDetails[$index])) {
            $this->orderDetails[$index]['unit_price'] = $newPrice;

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

    public function addProduct($id) {
        $product = Product::find($id);
        if (!$product || $product->stock <= 0) {
            session()->flash('error', __('store.no_hay_stock'));
            return;
        }

                // Busca el índice del producto en la edición actual
                $index = array_search($id, array_column($this->originalOrderDetails, 'product_id'));
                $index2 = array_search($id, array_column($this->orderDetails, 'product_id'));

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

                        'quantity' => 1,
                    ];

                    // Limpiar selección y cerrar modal
                    /* $this->newProductId = null; */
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
            /* session()->put('coupon_discount', [
                'code' => $coupon->code,
                'amount' => $this->discountAmount,
                'is_percentage' => $coupon->is_percentage,
            ]); */
        } else {
            session()->flash('error', __('store.cupon_incorrecto'));
            $this->discountAmount = 0;
            $this->appliedCoupon = null;
            /* session()->forget('coupon_discount'); */
        }
        $this->updateTotal();
    }
    // Método para quitar el cupón
    public function removeCoupon()
    {
        $this->couponCode = '';
        $this->discountAmount = 0;
        $this->appliedCoupon = null;
        /* session()->forget('coupon_discount'); */
        $this->updateTotal();
    }



    public function confirmarOrden()
    {

         // Verificar si la orden todavía está en estado Pendiente
        $order = Order::find($this->orderId);
        if (!$order) {
            $this->dispatch('swal', [
                'title' => __('store.ordennoencontrado'),
                'icon' => 'warning',
                'timer' => 5000,
            ]);
            return;
        }

        if ($order->status->description !== 'Pending') {
            $this->dispatch('swal_no_modif', [
                'title' => __('store.orden_no_status_pendiente'),
                'icon' => 'warning',
                'timer' => 5000,
            ]);
            return;
        }
        // Comienza una transacción para asegurar integridad
        DB::beginTransaction();


        // Validar datos del formulario
        $this->validate([
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'companyName' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'postcode' => 'required|string|max:20',
            'mobile' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'notes' => 'nullable|string',
        ]);



        try {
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
                            $product->updateStock($diferencia, 'salida', 'Editada por: '.Auth::user()->name.' Orden: '.(Order::find($this->orderId) ? Order::find($this->orderId)->number : null). ' Usuario: '.((Order::find($this->orderId) ? Order::find($this->orderId)->user->name : null)));
                            /* $product->decrement('stock', $diferencia); */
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
                        $product->updateStock($diferencia, 'devolucion', 'Editada por: '.Auth::user()->name.' Orden: '.(Order::find($this->orderId) ? Order::find($this->orderId)->number : null). ' Usuario: '.((Order::find($this->orderId) ? Order::find($this->orderId)->user->name : null)));
                        /* $product->increment('stock', $diferencia); */
                    }
                    // Si son iguales, no hacer nada
                } else {
                    // Producto eliminado → devolver stock
                    $product = Product::find($productoId);
                    $product->updateStock($cantidadOriginal, 'devolucion', 'Editada por: '.Auth::user()->name.' Orden: '.(Order::find($this->orderId) ? Order::find($this->orderId)->number : null). ' Usuario: '.((Order::find($this->orderId) ? Order::find($this->orderId)->user->name : null)));
                    /* $product->increment('stock', $cantidadOriginal); */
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
                        $product->updateStock($cantidad, 'salida', 'Editada por: '.Auth::user()->name.' Orden: '.(Order::find($this->orderId) ? Order::find($this->orderId)->number : null). ' Usuario: '.((Order::find($this->orderId) ? Order::find($this->orderId)->user->name : null)));
                        /* $product->decrement('stock', $cantidad); */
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

            // Actualizar la orden en la base de datos
            // Supongamos que tienes una orden en $this->orderId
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

            // Actualizar datos básicos de la orden
            $order->total = $this->total; // O calcula según tus reglas
            // Otros campos que debas actualizar

            $order->coupon_code = $this->appliedCoupon ? $this->appliedCoupon->code : null;
            $order->discount_amount = $this->discountAmount; // Asegúrate que exista este campo en `orders`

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

            // Inserta los nuevos detalles (CON costo histórico)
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

                $order->orderDetails()->create([
                    'product_id'  => $item['product_id'],
                    'quantity'    => $quantity,
                    'unit_price'  => number_format($item['unit_price'], 2, '.', ''),
                    'total_price' => number_format($item['unit_price'] * $quantity, 2, '.', ''),

                    // ✅ Costo histórico
                    'cost_unit'   => $costUnit,
                    'cost_total'  => $costUnit * $quantity,
                ]);
            }

            DB::commit();

            $invoice = $order->invoice;
            /* $invoice->issued_date = date('Y-m-d'); */
            $invoice->total_amount = $order->total; // o calcula según tus reglas

            $invoice->coupon_code = $order->coupon_code ?? null;


                $invoice->save();
            // Generar PDF
            $pdf = Pdf::loadView('Invoice.pdf', compact('invoice'));

            // Guardar el PDF en almacenamiento (opcional)
            $pdfPath = 'invoices/invo_'.$order->number.'.pdf';
            Storage::put($pdfPath, $pdf->output());

            // Guardar ruta en la factura si quieres accederla después
            $invoice->pdf_path = $pdfPath;
            $invoice->mail_send=false;
            $invoice->save();

            // Puedes redirigir o mostrar mensaje de éxito
            $this->dispatch('swal-redirect', [
                                'title' => __('store.orden_actualizada'),
                                'icon' => 'success',
                                'timer' => 3000,
                            ]);

            /* session()->forget('order_number');
            session()->forget('user_id');
            session()->forget('order_id');
            session()->forget('cart');
            session()->forget('coupon_discount'); */



        } catch (\Exception $e) {
            DB::rollBack();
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

        return view('livewire.edit-order', [
            'orderDetails' => $this->orderDetails,
            'products' => $products,
        ]);
    }
}
