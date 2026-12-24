<?php

use App\Http\Controllers\AuditLogDownloadController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\StockAuditController;
use App\Livewire\Admin\AuditLogs;
use App\Livewire\Admin\BugReports;
use App\Livewire\EditOrder;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Variant;
use App\Models\Vendor;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Livewire\Products\Index;
/* use App\Livewire\Counter; */
use App\Livewire\EditProduct;
use App\Livewire\NotificationsList;
use App\Livewire\ProductsByCategory;
use App\Mail\MailInvoiceOrder;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Reviews;
use App\Models\Testimonial;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;

// Rutas de descarga de logs
Route::middleware(['auth'])->group(function () {
    Route::get('/audit-logs/download-filtered', [AuditLogDownloadController::class, 'downloadFiltered'])
        ->name('audit-logs.download-filtered');
    Route::get('/audit-logs/download-old', [AuditLogDownloadController::class, 'downloadOld'])
        ->name('audit-logs.download-old');
});

// Ruta del componente Livewire
Route::get('/admin/audit-logs', AuditLogs::class)
    ->name('audit-logs.index')
    ->middleware('auth');

Route::get('/', function () {


       // Consulta para obtener estadísticas de productos
            $products = DB::table('order_details')
        ->join('orders', 'order_details.order_id', '=', 'orders.id')
        ->join('products', 'order_details.product_id', '=', 'products.id')
        ->select([
            'products.id',
            'products.name',
            'products.list_price',
            'products.image_url',
            DB::raw('SUM(order_details.quantity) as total_quantity'),
            DB::raw('SUM(order_details.quantity * order_details.unit_price) as total_revenue')
        ])
        ->whereNotNull('products.image_url')
        ->where('products.image_url', '!=', '')
        ->groupBy([
            'products.id',
            'products.name',
            'products.list_price',
            'products.image_url'
        ])
        ->get();



            // Top productos por cantidad vendida
            $topProducts = $products->sortByDesc('total_quantity')
                ->take(8)
                ->map(function($item) {
                    return [
                        'p' => [
                            'id' => $item->id,
                            'name' => $item->name,
                            'img' => $item->image_url,
                            'price' => Auth::check() ? number_format(Product::find($item->id)->precio_por_rol,2,'.', '') : $item->list_price  ,
                            'has_offer'=>Auth::check() ? Product::find($item->id)->has_offer : Product::find($item->id)->has_offer,
                            'price' => Auth::check() ? number_format(Product::find($item->id)->precio_por_rol, 2, '.', '') : Product::find($item->id)->list_price,
                            'price_sin_oferta' => Auth::check() ? number_format(Product::find($item->id)->price_without_offers, 2, '.', '') : Product::find($item->id)->price_without_offers,
                        ],

                    ];
                });



        return view('welcome')->with('t_ps' , $topProducts);
    })->name('home');

Route::get('/home2', function () {


        // Consulta para obtener estadísticas de productos
        $products = DB::table('order_details')
    ->join('orders', 'order_details.order_id', '=', 'orders.id')
    ->join('products', 'order_details.product_id', '=', 'products.id')
    ->select([
        'products.id',
        'products.name',
        'products.list_price',
        'products.image_url',
        DB::raw('SUM(order_details.quantity) as total_quantity'),
        DB::raw('SUM(order_details.quantity * order_details.unit_price) as total_revenue')
    ])
    ->whereNotNull('products.image_url')
    ->where('products.image_url', '!=', '')
    ->groupBy([
        'products.id',
        'products.name',
        'products.list_price',
        'products.image_url'
    ])
    ->get();



        // Top productos por cantidad vendida
        $topProducts = $products->sortByDesc('total_quantity')
            ->take(8)
            ->map(function($item) {
                return [
                    'p' => [
                        'id' => $item->id,
                        'name' => $item->name,
                        'img' => $item->image_url,
                        'price' => $item->list_price
                    ],

                ];
            });



    return view('welcome2')->with('t_ps' , $topProducts);
})->name('home2');

Route::get('/contact', function () {
                return view('Store.contact');
            })->name('contact');

            Route::get('/about-us', function () {
            return view('Store.about_us');
        })->name('about_us');
        Route::get('/why', function () {
            return view('Store.why');
        })->name('why');

        Route::get('/lang/{lang}', function ($lang) {
                    Session::put([
                        'applocale' => $lang,
                        'locale' => $lang,
                    ]);
                    return Redirect::back();
                })->name('change-lang');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    /* Route::get('/dashboard', Index::class)->name('dashboard'); */








    Route::middleware(['auth', 'not.invited'])->group(function () {











        Route::get('/dashboard', function () {
            return view('Store.index');
        })->name('dashboard');

        Route::get('/cart', function () {
            return view('Store.step-cart');
        })->name('step-cart');

        Route::get('/checkout', function () {
            return view('Store.step-checkout');
        })->name('step-checkout');

        Route::get('/order-success/{order}', function (Order $order) {
        return view('Store.order-success', compact('order'));
        })->name('order-success');

        Route::get('/Edit-Order/{orderId}', function ($orderId) {

            $order=Order::find(decrypt($orderId));
            if ($order->status->description !== 'Pending') {

                return redirect('my-orders');
            }
                return view('Store.edit-order', ['orderId' => $orderId]);
            })->name('edit-order');

        //Route::get('/Edit-Order/{orderId}', EditOrder::class)->name('edit-order');





            Route::get('/my-orders', function () {
                return view('Store.my-orders');
            })->name('my-orders');


            Route::get('/pdf/{id}', function ($id) { // <--- Añadir $id en la función
                $invoice = Invoice::find($id);

                if (!$invoice) {
                    abort(404, 'Invoice not found');
                }

                // Generar PDF usando la vista 'Invoice.pdf'
                $pdf = Pdf::loadView('Invoice.pdf', compact('invoice'));

                // Guardar el PDF en almacenamiento (opcional)
                $pdfPath = 'invoices2/invo_' . $invoice->order->number . '.pdf'; // Puedes personalizar el nombre del archivo
                Storage::put($pdfPath, $pdf->output());

                // Devolver la vista del PDF (puedes también devolver directamente el PDF si quieres que se descargue)
                return view('Invoice.pdf', compact('invoice'));
            });

            /* Route::get('/pdf/{id}', function () {
                    $invoice=Invoice::find($id);

                    // Generar PDF
                $pdf = Pdf::loadView('Invoice.pdf', compact('invoice'));

                // Guardar el PDF en almacenamiento (opcional)
                $pdfPath = 'invoices2/invo.pdf';
                Storage::put($pdfPath, $pdf->output());

                    return view('Invoice.pdf', compact('invoice'));
                })->name('pdf'); */


        /* Route::get('/store2', ProductsByCategory::class)->name('store2'); */
        Route::get('/products/{product}', EditProduct::class)->name('products.edit');

    });

/* Route::get('/counter', Counter::class); */


    /* Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard'); */

    Route::middleware(['role:Admin|Almacen|Vendedor'])->group(function () {



        Route::post('/clear-milestone-alert', function () {
            // No necesitamos hacer nada, las session flash se limpian automáticamente
            return response()->json(['success' => true]);
        })->name('clear-milestone-alert')->middleware('auth');

        // En routes/web.php
        Route::get('/orders/{order}/replacements', function ($order) {
            return view('Admin.replacements', ['order' => $order]);
        })->name('order_replacements');


        Route::get('/enviar-test', function () {
            $order = Order::find(54);
            if (!$order) {
                return 'Order no encontrada con ID 99';
            }

            // Verificar la factura
            $factura = $order->invoice; // Asegúrate de que la relación y la propiedad existen
            if (!$factura) {
                return 'Factura no encontrada para esta orden';
            }

            $filePath = $factura->pdf_path;

            if (!Storage::exists($filePath)) {
                return 'No se encontró la factura en PDF en storage.';
            } else {
                // Enviar el email
                Mail::to('rayfonticiella@gmail.com')->send(new MailInvoiceOrder($order, $filePath));
                //return view('Admin.mail-invoice') ->with (['order' => $order]);
             }
        });


        // En routes/web.php
            Route::get('/sales-statistics', function () {
                return view('Admin.admin-stats');
            })->middleware(['auth'])->name('sales.statistics');

        Route::get('/Admin', function () {

            /* foreach(Product::all() as $p){
                $p->StartHistoryStock();
            } */






            $categories = Category::withCount('products')->get();

            $labels = $categories->pluck('name')->toArray();
            $data = $categories->pluck('products_count')->toArray();

            $productosDataArray = [
                'labels' => $labels,
                'data' => $data,
            ];

            // Contar usuarios que tienen al menos una orden
                $usuariosConOrden = User::whereHas('orders')->count();

                // Contar usuarios que NO tienen orden, si quieres también
                $usuariosSinOrden = User::whereDoesntHave('orders')->count();

                $usuariosData = [
                    'labels' => [__('store.user_con'), __('store.user_sin')],
                    'data' => [$usuariosConOrden, $usuariosSinOrden],
                ];


                if (auth()->check() && auth()->user()->hasRole('Admin')) {
                    $lowStockCount = Product::whereColumn('stock', '<=', 'min_stock')
                        ->where('active', 1) // o ->where('active', 1) si usas entero
                        ->count();

                    // Solo si hay productos bajo stock
                    if ($lowStockCount > 0 && !Session::has('show_stock_alert')) {
                        // Guardar en la sesión que ya se mostró
                        Session::put('show_stock_alert', true);
                        // Pasar la cantidad a la vista (podrías guardarla en sesión o en la vista)
                        session(['low_stock_count' => $lowStockCount]);
                    }
                }




            return view('Admin.index-admin', [
                    'productosData' => $productosDataArray,
                    'usuariosData' => $usuariosData,
                ]);
        })->name('admin');


        Route::get('/Admin/Orders', function () {
            return view('Admin.order-admin');
        })->name('admin-order');

        Route::get('/Admin/By-Orders', function () {
            return view('Admin.orders-by-admin');
        })->name('admin-by-order');



        Route::get('/admin-checkout', function () {
            return view('Admin.admin-step-checkout');
        })->name('admin-step-checkout');



        Route::get('/Admin/Edit-Order', function () {
            return view('Admin.edit-order-admin');
        })->name('admin-edit-order');


        // En routes/web.php
        Route::post('/admin/orders/release-lock/{order}', function (Order $order) {
            $lockKey = 'order_edit_lock_' . $order->id;
            session()->forget($lockKey);
            cache()->forget('order_lock_' . $order->id);

            return response()->json(['success' => true]);
        })
            ->name('admin.order.release-lock');






        Route::get('/Admin/Invoices', function () {
            return view('Admin.invoice-admin');
        })->name('admin-invoice');


    Route::middleware(['role:Admin|Almacen'])->group(function () {

        Route::get('/Admin/Warehouses', function () {
            return view('Admin.warehouse-admin');
        })->name('admin-warehouse');

        Route::get('/Admin/Categorys', function () {
            return view('Admin.category-admin');
        })->name('admin-category');

        Route::get('/Admin/Products', function () {
            return view('Admin.product-admin');
        })->name('admin-product');

        Route::get('/Admin/Alert-Stock', function () {
            return view('Admin.alert-stock-admin');
        })->name('admin-alert-stock');


        Route::get('/Admin/Vendors', function () {
            return view('Admin.vendor-admin');
        })->name('admin-vendor');

        Route::get('/Admin/Variant', function () {
            return view('Admin.variant-admin');
        })->name('admin-variant');

        Route::get('/Admin/Coupon', function () {
            return view('Admin.coupon-admin');
        })->name('admin-coupon');








            Route::middleware(['role:Admin'])->group(function () {


            Route::get('/admin/bug-reports',function () {
                    return view('Admin.bugs-admin');
                })->name('admin.bug-reports');





            // exportar sql de tablas
            Route::get('/exportar-tabla/{nombre_tabla}', function (Request $request, $nombre_tabla) {
                try {
                    // Validar tabla
                    if (!Schema::hasTable($nombre_tabla)) {
                        return "Error: La tabla '{$nombre_tabla}' no existe";
                    }

                    // Parámetros opcionales
                    $soloEstructura = $request->query('estructura', false);
                    $where = $request->query('where', null);
                    $nombreSalida = $request->query('nombre', "backup_{$nombre_tabla}.sql");

                    // Obtener estructura
                    $columnas = Schema::getColumnListing($nombre_tabla);

                    // Iniciar contenido SQL
                    $sql = "-- ===========================================\n";
                    $sql .= "-- Exportación de base de datos\n";
                    $sql .= "-- Tabla: {$nombre_tabla}\n";
                    $sql .= "-- Fecha: " . date('d/m/Y H:i:s') . "\n";
                    $sql .= "-- ===========================================\n\n";

                    $sql .= "SET FOREIGN_KEY_CHECKS=0;\n";
                    $sql .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
                    $sql .= "SET AUTOCOMMIT = 0;\n";
                    $sql .= "START TRANSACTION;\n\n";

                    // Obtener CREATE TABLE
                    $createTable = DB::select("SHOW CREATE TABLE {$nombre_tabla}");
                    $sql .= $createTable[0]->{'Create Table'} . ";\n\n";

                    // Insertar datos si no es solo estructura
                    if (!$soloEstructura) {
                        $query = DB::table($nombre_tabla);

                        // Aplicar filtro WHERE si existe
                        if ($where) {
                            $query->whereRaw($where);
                        }

                        $datos = $query->get();

                        if (count($datos) > 0) {
                            $sql .= "-- \n-- Volcado de datos para la tabla `{$nombre_tabla}`\n-- \n\n";

                            foreach ($datos as $fila) {
                                $sql .= "INSERT INTO `{$nombre_tabla}` (";
                                $sql .= "`" . implode("`, `", $columnas) . "`";
                                $sql .= ") VALUES (";

                                $valores = [];
                                foreach ($columnas as $columna) {
                                    $valor = $fila->$columna;
                                    if ($valor === null) {
                                        $valores[] = "NULL";
                                    } else {
                                        $valores[] = "'" . addslashes($valor) . "'";
                                    }
                                }
                                $sql .= implode(", ", $valores) . ");\n";
                            }
                            $sql .= "\n";
                        } else {
                            $sql .= "-- No hay datos para insertar\n\n";
                        }
                    }

                    $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
                    $sql .= "COMMIT;\n";

                    // Guardar en storage
                    $rutaArchivo = storage_path("app/exports/{$nombreSalida}");

                    // Crear directorio si no existe
                    if (!file_exists(storage_path('app/exports'))) {
                        mkdir(storage_path('app/exports'), 0755, true);
                    }

                    // Guardar el archivo
                    file_put_contents($rutaArchivo, $sql);

                    // Retornar mensaje de éxito
                    return response()->json([
                        'success' => true,
                        'message' => 'Archivo SQL guardado exitosamente',
                        'archivo' => $nombreSalida,
                        'ruta' => $rutaArchivo,
                        'tamaño' => filesize($rutaArchivo) . ' bytes'
                    ]);

                } catch (\Exception $e) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Error al exportar: ' . $e->getMessage()
                    ], 500);
                }
            });


                //Route::get('/audit-logs', AuditLogs::class)->name('admin.audit-logs');
                Route::get('/Admin/offer', function () {

                    return view('Admin.offer-admin');
                })->name('offer.index');


                Route::get('/Admin/notifications', function () {

                    return view('Admin.notis-admin');
                })->name('notifications.index');


                Route::get('/Admin/audit-logs', function () {

                    return view('Admin.audit-admin');
                })->name('admin.audit-logs');


                Route::get('/Admin/verify', function () {
                    // Obtiene todas las órdenes
                        $ordenes = Order::with('orderDetails')->get();

                        $ordenesNoCoinciden = [];

                        foreach ($ordenes as $order) {
                            $sumaDetalles = $order->orderDetails->sum('total_price');
                            if ($order->total != number_format($sumaDetalles,2,'.', '')) {
                                $ordenesNoCoinciden[] = [
                                    'order_id' => $order->id,
                                    'numero' => $order->number,
                                    'total_orden' => $order->total,
                                    'suma_detalles' => number_format($sumaDetalles,2,'.', ''),
                                ];
                            }
                        }

                        return $ordenesNoCoinciden;
                })->name('admin-verify');



                Route::get('/Admin/stats', [StatsController::class, 'index'])->name('admin-stats');

                Route::post('/clear-stock-alert', function () {
                    Session::forget('low_stock_count');
                    return response()->json(['status' => 'ok']);
                })->name('clear-stock-alert');



                Route::get('/Admin/testimonial', function () {
                    $test=Testimonial::all();
                    $reviews=Reviews::all();
                /*  User::factory()->count(100)->create(); */
                    return ['testimonial'=>$test,'reviews'=>$reviews];
                })->name('admin-testimonial');



                Route::get('/Admin/Role', function () {
                    return view('Admin.role-admin');
                })->name('admin-roles');

                Route::post('/import', function (Request $request) {
                        // Validar que se envió un archivo CSV
                        $request->validate([
                            'csv_file' => 'required|file|mimes:csv,txt'
                        ]);

                        $file = $request->file('csv_file');

                        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
                            $header = fgetcsv($handle, 2590, ';');

                            while (($data = fgetcsv($handle, 2734, ';')) !== false) {
                                $nombreProducto = trim($data[0]);
                                /* $nombreCorregido = str_replace(['¤', '�', '�'], 'ñ', $nombreProducto);

                                // Asegurarse de que la conexión está en utf8mb4
                                DB::statement("SET NAMES 'utf8mb4'");
                                DB::statement("SET CHARACTER SET utf8mb4");
                                DB::statement("SET SESSION collation_connection = 'utf8mb4_unicode_ci'"); */
                                //$nombreProducto = mb_convert_encoding($nombreProducto, 'UTF-8', mb_detect_encoding($nombreProducto, 'UTF-8, ISO-8859-1', true));


                                // Verificar si ya existe un producto con ese nombre
                                $existeProducto = Product::where('id', $nombreProducto)->first();

                                if ($existeProducto) {
                                    // Si no está en UTF-8, conviértela

                                    // Antes de insertar, verifica la codificación de la cadena en PHP
                                    /* dd($nombreProducto); */
                                    // Crear el producto
                                    if($data[3]!='' && $data[3]!=null){
                                        $existeProducto->stock=$data[3];
                                        $existeProducto->save();
                                    }

                                }else{
                                    Product::create([
                                    'name' => $data[2],

                                    'stock'=>$data[3] ,
                                    'list_price'=> 1,
                                    'min_stock'=> 5,


                                    // otros campos...
                                ]);

                                }
                            }

                            fclose($handle);
                        }

                        return back()->with('success', 'Productos importados correctamente.');
                    })->name('import');

                Route::post('/import1', function (Request $request) {

                    // Validar que se envió un archivo
                    $request->validate([
                        'csv_file' => 'required|file|mimes:csv,txt'
                    ]);

                    // Obtener archivo
                    $file = $request->file('csv_file');

                    // Leer el archivo
                    if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
                        // Opcional: leer encabezados
                        /* $header = fgetcsv($handle, 2590, ','); */
                        $w=null;
                        $c=null;
                        $va=null;
                        $ve=null;

                        while (($data = fgetcsv($handle, 2590, ',')) !== false) {

                                if($data[1]!='' && $data[1]!=null){
                                    $aux=Variant::where('name',$data[1])->first();
                                    if ($aux) {
                                        $va=$aux->id;
                                    } else {
                                        $va=null;
                                    }
                                }

                                if($data[2]!='' && $data[2]!=null){
                                    $aux2=Warehouse::where('name',$data[2])->first();
                                    if ($aux2) {
                                        $w=$aux2->id;
                                    } else {
                                        $w=null;
                                    }
                                }

                                if($data[3]!='' && $data[3]!=null){
                                    $aux3=Category::where('name',$data[3])->first();
                                    if ($aux3) {
                                        $c=$aux3->id;
                                    } else {
                                        $c=null;
                                    }
                                }

                                if($data[4]!='' && $data[4]!=null){
                                    $aux4=Vendor::where('name',$data[4])->first();
                                    if ($aux4) {
                                        $ve=$aux4->id;
                                    } else {
                                        $ve=null;
                                    }
                                }

                                Product::create([
                                    'name' => $data[0],
                                    'sku'=> $data[5],
                                    'barcode'=> $data[6],

                                    'stock'=> ($data[7]==''  || $data[7]=='In Stock') ? null : intval(floatval(str_replace(',', '.', $data[7]))),
                                    'list_price'=> $data[8]=='' ? null : $data[8],
                                    'cost_unit'=> $data[9]=='' ? null : ((strpos($data[9], '-') !== false) ? str_replace(',', '',substr($data[9], strpos($data[9], '-') + 1)) : str_replace(',', '', $data[9])),
                                    'total_value'=> $data[10]=='' ? null : ((strpos($data[10], '-') !== false) ? str_replace(',', '',substr($data[10], strpos($data[10], '-') + 1)) : str_replace(',', '', $data[10])),
                                    'potencial_revenue'=> $data[11]=='' ? null : str_replace(',', '', $data[11]),
                                    'potencial_profit'=> ($data[12]=='' || $data[12]=='#VALUE!') ? null : str_replace(',', '', $data[12]),
                                    'profit_margin'=> $data[13]=='' ? null : str_replace(',', '',rtrim($data[13], '%')),
                                    'markup'=> $data[14]=='' ? null : str_replace(',', '',rtrim($data[14], '%')),
                                    'warehouse_id'=> $w,
                                    'category_id'=> $c,
                                    'variant_id'=> $va,
                                    'vendor_id'=> $ve,

                                    // otros campos...
                                ]);
                            }
                            // Aquí puedes mapear los datos a tus campos de base
                            // Ejemplo para un modelo User, adaptalo a tu estructura


                        fclose($handle);
                    }

                    return back()->with('success', 'Datos importados correctamente.');
                })->name('import1');

                Route::get('/Admin/Reviews', function () {
                    return view('Admin.admin-reviews');
                })->name('admin-reviews');



                // routes/web.php (dentro del grupo admin)



                    // routes/web.php
                    Route::prefix('simple-audit')->name('admin.simple-audit.')->group(function() {
                        Route::get('/', [StockAuditController::class, 'index'])->name('index');
                        Route::get('/product/{product}', [StockAuditController::class, 'show'])->name('show');
                        Route::post('/product/{product}/fix', [StockAuditController::class, 'fix'])->name('fix');
                        Route::get('/quick-audit', [StockAuditController::class, 'quickAudit'])->name('quick');
                    });


            });
        });



    Route::middleware(['role:Admin|Vendedor'])->group(function () {


            Route::get('/Admin/Users', function () {
                    $users=User::all();
                /*  User::factory()->count(100)->create(); */
                    return view('Admin.users', compact('users'));
                })->name('admin-users');

                });

     });





});

