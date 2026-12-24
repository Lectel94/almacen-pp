<?php

namespace App\Listeners;

use App\Events\Laravel\Fortify\Events\Login;
use App\Models\TempCart;
use App\Models\User;
use Illuminate\Auth\Events\Login as EventsLogin;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SyncCartOnLogin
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
    public function handle(EventsLogin $event): void
    {

        $user = $event->user;

         $u=User::find($user->id);
         if($u){
            if($u->declined_testimonial){
                $u->declined_testimonial = 0;
                $u->save();
            }

         }



        // Buscar el carrito en base de datos
        $tempCart = TempCart::where('user_id', $user->id)->first();

        if ($tempCart) {
            // Decodificar y poner en sesión
            $items = json_decode($tempCart->items, true);

            $cart = [];

            foreach ($items as $item) {
                $cart[] = [
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity']
                ];
            }



            session(['cart' => $cart]);
        } else {
            // Si no hay carrito, asegurate de que session esté vacía
            session(['cart' => []]);
        }
    }
}
