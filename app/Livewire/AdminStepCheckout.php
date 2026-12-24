<?php

namespace App\Livewire;

use App\Models\Coupon;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Status;
use App\Models\User;
use App\Services\AuditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class AdminStepCheckout extends Component
{



    // Campos del formulario
    public $firstName, $lastName, $companyName, $address, $city, $country, $postcode, $mobile, $email;
    public $notes = '';
   /*  public $createAccount = false; */
    /* public $shipToDifferentAddress = false; */


   /*  public $shippingOptions = [
        'free' => false,
        'flat' => false,
        'local' => false,
    ]; */

   public $cartItemsAux = [];
    public $subtotal = 0;
    public $shippingCost = 0;
    public $total = 0;
    public $shippingDestination = 'pendiente'; // o directamente el país

    // Campos del cupón
    public $couponCode;
    public $discountAmount = 0;
    public $appliedCoupon = null; // Objeto con info del cupón

    public $customers = [];
    public $selectedCustomerId = null;


     protected $auditService;

    public function boot(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }


    public function mount()
    {

        $userId = session('selected_user_id');
        if ($userId) {
            $this->selectedCustomerId = $userId;
            $this->updatedSelectedCustomerId();
        }
        $this->customers = User::all();
        //$this->customers = User::clientsForUser(auth()->user());
        $this->loadCart();
         $this->validateCartStock();
        $this->loadCouponFromSession(); // Cargar cupón desde sesión
        $this->calculateSubtotal();
        $this->calculateTotal();
    }

    public function PrecioProductoParaUsuario(Product $product)
    {
        if (!$this->selectedCustomerId) {
            return $product->list_price;
        }
        $user = User::find($this->selectedCustomerId);
        if ($user) {
            return $product->precioParaUsuario($user);
        }
        return $product->list_price;
    }


    #[\Livewire\Attributes\On('inputChanged')]
    public function updatedSelectedCustomerId()
    {
        // Solo si hay un usuario seleccionado
        if ($this->selectedCustomerId) {
            $user = User::find($this->selectedCustomerId);
            session(['selected_user_id' => $this->selectedCustomerId]);
            if ($user) {
                // Asignar los datos del usuario a las propiedades del formulario
                $this->firstName = $user->name ?? '';
                $this->lastName = $user->last_name ?? '';
                $this->email = $user->email ?? '';
                $this->address = $user->address ?? '';
                $this->city = $user->city ?? '';
                $this->country = $user->country ?? '';
                $this->postcode = $user->zip_code ?? '';
                $this->mobile = $user->phone ?? '';
                $this->companyName = $user->business_name ?? '';


                // Agrega otros campos que tengas en el perfil
            }
        }
        $this->calculateSubtotal();
            $this->calculateTotal();
    }


    public function proceedToCheckout()
            {

                if (auth()->user()->hasRole('Admin') && !$this->selectedCustomerId) {

                    //session()->flash('error_user', __('store.seleccione_usuario'));
                    $this->addError('selectedCustomerId', __('store.seleccione_usuario'));
                    return;
                }


                // Validar stock aquí
                $cart = session()->get('cart', []);
                $messages = [];
                $canProceed = true;

                foreach ($cart as $item) {
                    $product = Product::find($item['product_id']);
                    if ($product && $product->stock < $item['quantity']) {
                        $canProceed = false;
                        $messages[] = __('store.el_producto').$product->name. __('store.solo_tiene'). $product->stock. __('store.u_disponibles');
                    }
                }

                if ($canProceed) {
                    // Redireccionar a la vista de checkout
                    $this->submitOrder();
                } else {
                    // Mostrar mensaje en frontend
                    // Puedes usar eine propiedad Livewire o evento
                    $this->dispatch('stock-problem', [
                        'messages' => $messages,
                    ]);
                }
            }


    public function validateCartStock()
        {
            $messages = [];

            foreach ($this->cartItemsAux as $item) {
                $product = $item['product'];
                $quantity = $item['quantity'];
                if ($product->stock < $quantity) {
                    $messages[] = __('store.el_producto').$product->name. __('store.solo_tiene'). $product->stock. __('store.u_disponibles');
                }
            }


            if (count($messages) > 0) {
                $this->dispatch('stock-problem', [
                    'messages' => $messages,
                ]);
            }
        }

        // Eliminar del carrito
    public function removeFromCart($productId)
    {
        unset($this->cartItemsAux[$productId]);
        $this->saveCart();
        $this->loadCart();
        $this->calculateSubtotal();
        $this->calculateTotal();
        $this->dispatch('updateCart');
    }

    public function updateQuantity($productId, $quantity)
    {

        $product=Product::find($productId);
        if ($quantity <= 0) {
            $this->removeFromCart($productId);
            return;
        }

        if ($product->stock >= $quantity) {
            $cartSession = session()->get('cart', []);
            foreach ($cartSession as &$item) {
                if ($item['product_id'] == $productId) {
                    $item['quantity'] = $quantity;
                    break;
                }
            }
            session()->put('cart', $cartSession);
            $this->loadCart(); // recarga los datos del carrito
            $this->calculateSubtotal();
            $this->calculateTotal();
            $this->dispatch('updateCart');
        }else{

            $cartSession = session()->get('cart', []);
            foreach ($cartSession as &$item) {
                if ($item['product_id'] == $product->id) {
                    $item['quantity'] = $product->stock;
                    break;
                }
            }
            session()->put('cart', $cartSession);
            $this->loadCart(); // recarga los datos del carrito
            $this->calculateSubtotal();
            $this->calculateTotal();
            $this->dispatch('updateCart');

            $this->dispatch('swal', [
                'title' => __('store.no_hay_stock'),
                'icon' => 'warning',
                'timer' => 4000,
                'quantity' => $product->stock,
                'productId' => $product->id,
            ]);
        }

        if($this->appliedCoupon){
            $this->applyCoupon();
        }



    }



    public function loadCart()
    {
        $cartSession = session()->get('cart', []);
        $this->cartItemsAux = [];

        foreach ($cartSession as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $this->cartItemsAux[$product->id] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                ];
            }
        }
    }

    public function saveCart()
    {
        // Cuando guardes, solo guardas IDs y cantidades
        $cartToSave = [];
        foreach ($this->cartItemsAux as $productId => $item) {
            $cartToSave[] = [
                'product_id' => $productId,
                'quantity' => $item['quantity'],
            ];
        }
        session()->put('cart', $cartToSave);
    }

    public function loadCouponFromSession()
    {
        $couponData = session()->get('coupon_discount');
        if ($couponData) {
            $this->appliedCoupon = (object) [
                'code' => $couponData['code'],
                'is_percentage' => $couponData['is_percentage'],
            ];
            $this->discountAmount = $couponData['amount'];
            $this->couponCode = $couponData['code'];
        } else {
            $this->appliedCoupon = null;
            $this->discountAmount = 0;
            $this->couponCode =null;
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
        $this->calculateTotal();
    }

    // Método para quitar el cupón
    public function removeCoupon()
    {
        $this->couponCode = '';
        $this->discountAmount = 0;
        $this->appliedCoupon = null;
        session()->forget('coupon_discount');
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->total = number_format( ($this->subtotal + $this->shippingCost - number_format($this->discountAmount,2,'.', '')),2,'.', '');
    }

    public function calculateSubtotal()
    {
        $total = 0;
        foreach ($this->cartItemsAux as $item) {
            $total += number_format($this->PrecioProductoParaUsuario($item['product']),2,'.', '') * $item['quantity'];
        }
        $this->subtotal = $total;
    }





    public function submitOrder()
    {
        // Validar datos del formulario
        $this->validate([
            'firstName' => 'nullable|string|max:255',
            'lastName' => 'nullable|string|max:255',
            'companyName' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postcode' => 'nullable|string|max:20',
            'mobile' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'notes' => 'nullable|string',
        ]);

        // Inicializar servicio de auditoría
        $auditService = new AuditService();

        try {
            // Crear la orden
            $order = new Order();
            $order->user_id = $this->selectedCustomerId;
            $order->first_name = $this->firstName;
            $order->last_name = $this->lastName;
            $order->company_name = $this->companyName;
            $order->address = $this->address;
            $order->city = $this->city;
            $order->country = $this->country;
            $order->postcode = $this->postcode;
            $order->mobile = $this->mobile;
            $order->email = $this->email;
            $order->notes = $this->notes;
            $order->total = $this->total;
            $order->status_id = 1;
            $order->save();

            $order->number = "LFD-".$order->id;
            $order->coupon_code = $this->appliedCoupon ? $this->appliedCoupon->code : null;
            $order->discount_amount = $this->appliedCoupon ? $this->discountAmount : null;
            $order->save();


            // Guardar los artículos del pedido (CON costo histórico)
            $orderDetails = [];
            foreach ($this->cartItemsAux as $item) {
                $product = $item['product'];
                $unitPrice = number_format($this->PrecioProductoParaUsuario($product), 2, '.', '');
                $quantity  = $item['quantity'];
                $costUnit  = (float) ($product->cost_unit ?? 0);

                $orderDetail = OrderDetail::create([
                    'order_id'    => $order->id,
                    'product_id'  => $product->id,
                    'quantity'    => $quantity,
                    'unit_price'  => $unitPrice,
                    'total_price' => $unitPrice * $quantity,

                    // ✅ Costo histórico: se congela al momento de la venta
                    'cost_unit'   => $costUnit,
                    'cost_total'  => $costUnit * $quantity,
                ]);
                $orderDetails[] = $orderDetail;
            }

            // Recalcular stocks
            $stockUpdates = [];
            foreach ($this->cartItemsAux as $item) {
                $p = $item['product'];
                $oldStock = $p->stock;
                $p->updateStock($item['quantity'], 'salida', 'Orden: '.$order->number. ' Usuario: '.$order->user->name);
                $stockUpdates[] = [
                    'product_id' => $p->id,
                    'product_name' => $p->name,
                    'old_stock' => $oldStock,
                    'new_stock' => $p->stock,
                    'quantity_used' => $item['quantity']
                ];
            }

            // Crear la factura
            $invoice = new Invoice();
            $invoice->order_id = $order->id;
            $invoice->issued_date = date('Y-m-d');
            $invoice->total_amount = $order->total;
            $invoice->coupon_code = $order->coupon_code ?? null;
            $invoice->discount_amount = $order->discount_amount ?? null;
            $invoice->save();

            // Generar PDF
            $pdf = Pdf::loadView('Invoice.pdf', compact('invoice'));
            $pdfPath = 'invoices/invo_'.$order->number.'.pdf';
            Storage::put($pdfPath, $pdf->output());
            $invoice->pdf_path = $pdfPath;
            $invoice->save();

            // ========== AUDITORÍA CON LOS NUEVOS MÉTODOS ==========

            // 1. Auditoría de la orden creada
            $auditService->logOrderCreation(
                order: $order,
                orderDetails: $orderDetails,
                stockUpdates: $stockUpdates,
                cartItems: $this->cartItemsAux,
                description: "Nueva orden #{$order->number} creada para {$order->first_name} {$order->last_name}"
            );

            // 2. Auditoría de la factura creada
            $auditService->logInvoiceCreation(
                invoice: $invoice,
                order: $order,
                description: "Factura generada automáticamente para orden #{$order->number}"
            );



            // Limpiar sesiones
            session()->forget('cart');
            session()->forget('selected_user_id');
            session()->forget('coupon_discount');

            session()->flash('message', __('store.orden_exito'));

            // Redireccionar
            return redirect()->route('admin-order');

        } catch (\Exception $e) {
            // Auditoría de error
            $auditService->logAction(
                action: 'ORDER_CREATION_FAILED',
                description: "Error al crear orden: " . $e->getMessage(),
                oldValues: [
                    'attempted_data' => [
                        'customer_id' => $this->selectedCustomerId,
                        'total' => $this->total,
                        'cart_items_count' => count($this->cartItemsAux)
                    ],
                    'error' => $e->getMessage()
                ],
                newValues: [
                    'status' => 'creation_failed',
                    'error_time' => now()->toDateTimeString()
                ]
            );

            // Re-lanzar la excepción o manejar el error
            throw $e;
        }
    }
    public function goBack()
    {

        return redirect()->route('admin-by-order');
    }

   public function render()
    {

        // Usar los datos cargados en $cartItemsAux
        $cartItems = $this->cartItemsAux;



        return view('livewire.admin-step-checkout', [
            'cartItems' => $cartItems,

        ]);
    }
}

