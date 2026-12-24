<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Carbon;

class ProductsByCategory extends Component
{
    use WithPagination;

    public $categories;
    public $selectedCategory = null;
    public $search = '';
    public $sortOption = 'price_asc';

    public $cartItems = []; // contiene los productos y cantidad
    public $quantities = [];
    public $new=false;

    protected $paginationTheme = 'tailwind';

    protected $listeners = [
        'addProductById' => 'addProductById',
        'searchUpdated' => 'updateSearch',
        'sortUpdated' => 'updateSort',
        'openModal'=>'openModal',
        'add-cart-modal'=>'add_cart_modal',
    ];

    public function mount()
    {
        $this->categories = Category::whereHas('products', function($q) {
            $q->where('stock', '>', 0)
            ->where('active', true);
        })->get();
        $this->loadCart();
    }

    public function add_cart_modal($data){
        $productId = $data['id'];
        $quantity = $data['quantity'] ?? 1;
        $product  =Product::find($productId);

        $cant_aux=$this->cartItems[$productId]['quantity'] ?? 0;

        if ($product->stock >= ($cant_aux + $quantity)) {
            if($product){
                if (isset($this->cartItems[$productId])) {
                            $this->cartItems[$productId]['quantity'] += $quantity;
                        } else {
                            $this->cartItems[$productId] = [
                                'product' => $product,
                                'quantity' => $quantity,
                            ];
                        }

                        $this->saveCart();

                        $this->dispatch('updateCart', count($this->cartItems));
            }
        }else{
            $this->dispatch('swal', [
                'title' => __('store.no_hay_stock'),
                'icon' => 'warning',
                'timer' => 4000,
            ]);
        }
    }

    public function openModal($id){
        $this->dispatch('open-modal-product',$id);
    }

    public function updateSearch($search)
    {
        $this->search = $search;
    }

    public function updateSort($sortOption)
    {
        $this->resetPage();
        $this->sortOption = $sortOption;
    }

    private function getSortedQuery($query)
    {
        switch ($this->sortOption) {
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('list_price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('list_price', 'desc');
                break;
        }

        return $query;
    }

    public function loadCart()
    {
        $cartSession = session()->get('cart', []);
        $this->cartItems = [];

        foreach ($cartSession as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $this->cartItems[$product->id] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                ];
            }
        }
    }

    public function saveCart()
    {
        $cartToSave = [];
        foreach ($this->cartItems as $productId => $item) {
            $cartToSave[] = [
                'product_id' => $productId,
                'quantity' => $item['quantity'],
            ];
        }
        session()->put('cart', $cartToSave);
    }

    public function addProductById($productId)
    {
        $product = Product::find($productId);
        if ($product) {
            $this->addToCart($product);
            $this->loadCart();
        }
    }

    public function addToCart($product, $quantity = 1)
    {
        $productId = $product->id;
        $quantity = $this->quantities[$productId] ?? 1;
        $cant_aux=$this->cartItems[$productId]['quantity'] ?? 0;

        if ($product->stock >= ($cant_aux + $quantity)) {
            if (isset($this->cartItems[$productId])) {
                $this->cartItems[$productId]['quantity'] += $quantity;
            } else {
                $this->cartItems[$productId] = [
                    'product' => $product,
                    'quantity' => $quantity,
                ];
            }

            $this->saveCart();
            $this->dispatch('updateCart', count($this->cartItems));
        }else{
            $this->dispatch('swal', [
                'title' => __('store.no_hay_stock'),
                'icon' => 'warning',
                'timer' => 4000,
            ]);
        }
    }

    public function removeFromCart($productId)
    {
        unset($this->cartItems[$productId]);
        $this->saveCart();
        $this->loadCart();
        $this->dispatch('updateCart', count($this->cartItems));
    }

    public function getTotal()
    {
        $total = 0;
        foreach ($this->cartItems as $item) {
            $total += $item['product']->precio_por_rol * $item['quantity'];
        }
        return $total;
    }

    public function selectCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;
        $this->reset('search');
        $this->dispatch('reset_search');
        $this->resetPage();
    }

    // Método para obtener categorías virtuales con conteos
    private function getVirtualCategories()
    {
        $totalProductsCount = Product::where('active', true)
            ->where('stock', '>', 0)
            ->count();

        $newProductsCount = Product::where('active', true)
            ->where('stock', '>', 0)
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->count();

        return [
            'all' => [
                'id' => 'all',
                'name' => __('store.all_products'),
                'type' => 'virtual',
                'count' => $totalProductsCount
            ],
            'new' => [
                'id' => 'new',
                'name' => __('store.new_products'),
                'type' => 'virtual',
                'count' => $newProductsCount
            ]
        ];
    }

    public function render()
    {
        $productsQuery = Product::query();

        // Filtrar por categoría seleccionada
        if ($this->selectedCategory) {
            if ($this->selectedCategory === 'all') {
                // Mostrar todos los productos - no aplicar filtro
            } elseif ($this->selectedCategory === 'new') {
                // Filtrar productos nuevos (últimos 30 días)
                $thirtyDaysAgo = Carbon::now()->subDays(30);
                $productsQuery->where('created_at', '>=', $thirtyDaysAgo);
            } else {
                // Filtrar por categoría de base de datos
                $productsQuery->whereHas('category', function ($q) {
                    $q->where('id', $this->selectedCategory);
                });
            }
        }

        // Agregar filtro por búsqueda
        if ($this->search) {
            $productsQuery->where('name', 'like', '%' . $this->search . '%');
        }

        // Filtrar solo productos active
        $productsQuery->where('active', 1);

        // Filtrar solo productos con stock > 0
        $productsQuery->where('stock', '>', 0);

        if ($this->sortOption) {
            $productsQuery = $this->getSortedQuery($productsQuery);
        }

        // Paginar resultados
        $products = $productsQuery->paginate(20);

        // Obtener todas las categorías (reales + virtuales)
        $virtualCategories = $this->getVirtualCategories();
        $allCategories = collect();

        // Agregar categorías virtuales
        $allCategories->push((object) $virtualCategories['all']);

        // Filtrar productos nuevos (últimos 30 días)
                $thirtyDaysAgo = Carbon::now()->subDays(30);
                $productsQuery->where('created_at', '>=', $thirtyDaysAgo);
                if($productsQuery->count()>0){
                    $allCategories->push((object) $virtualCategories['new']);
                    $this->new=true;
                }


        // Agregar categorías reales de la base de datos
        $allCategories = $allCategories->merge($this->categories);

        //dd($allCategories);

        return view('livewire.products-by-category', [
            'products' => $products,
            'cartItems' => $this->cartItems,
            'total' => $this->getTotal(),
            'allCategories' => $allCategories,
            'virtualCategories' => $virtualCategories,
        ]);
    }

}
