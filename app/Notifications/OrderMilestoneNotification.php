<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderMilestoneNotification extends Notification
{
    use Queueable;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['database']; // Solo base de datos, no broadcasting
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => '¡Hito de órdenes alcanzado! 🎉',
            'message' => "La orden #{$this->order->number} ha alcanzado o superado el número 1000.",
            'order_id' => $this->order->id,
            'order_number' => $this->order->number,
            'type' => 'order_milestone',
            'icon' => 'fas fa-trophy',
            'color' => 'bg-yellow-100 border-yellow-400 text-yellow-800',
            'timestamp' => now(),
            'url' => route('admin.orders.show', $this->order->id),
        ];
    }
}
