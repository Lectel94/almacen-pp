<?php

namespace App\Listeners;

use App\Events\Laravel\Fortify\Events\Logout;
use App\Models\TempCart;
use App\Models\User;
use Illuminate\Auth\Events\Logout as EventsLogout;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Auth;

class SyncCartOnLogout
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(EventsLogout $event): void
    {
        $this->saveCartDB();
    }

    public function saveCartDB()
    {
        if (Auth::check()) {
            $u=User::find(Auth::user()->id);
           if($u){
            if($u->declined_testimonial){
                $u->declined_testimonial = 0;
                $u->save();
            }

         }
            // Obtener los items del carrito en sesión
            $sessionCart = session('cart', []);
            $items = [];

            foreach ($sessionCart as $productId => $item) {
                $items[] = [
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity']
                ];
            }

            // Buscar si ya existe un carrito no finalizado
            $tempCart = TempCart::where('user_id', auth()->id())->first();

            if ($tempCart) {
                $tempCart->items = json_encode($items);
                $tempCart->save();
            } else {
                TempCart::create([
                    'user_id' => auth()->id(),
                    'items' => json_encode($items),
                ]);
            }
        }
    }
}
