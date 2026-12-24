<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\MilestoneNotification;
use Illuminate\Support\Facades\Log;

class AdminMilestoneNotifier extends Component
{
    public $notifications = [];

    // Asegurar que estos listeners estén definidos
    protected $listeners = [
        'markAsShown' => 'markAsShown',
        'refreshNotifications' => 'loadNotifications'
    ];

    public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        if (auth()->check()) {
            $this->notifications = MilestoneNotification::pending()
                ->with(['order'])
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function($notification) {
                    return [
                        'id' => $notification->id,
                        'total_orders' => $notification->total_orders,
                        'milestone' => $notification->milestone,
                        'order_id' => $notification->order_id,
                        'order' => $notification->order ? [
                            'number' => $notification->order->number,
                            'first_name' => $notification->order->first_name,
                            'last_name' => $notification->order->last_name,
                        ] : null
                    ];
                })->toArray();
        }
    }

    // Asegurar que este método sea público
    public function markAsShown($notificationId)
    {
        Log::info("Marcando notificación como vista: " . $notificationId);

        $notification = MilestoneNotification::find($notificationId);

        if ($notification ) {
            $notification->update(['shown' => true]);
            $this->loadNotifications(); // Recargar las notificaciones
        }
    }

    public function markAllAsShown()
    {
        Log::info("Marcando todas las notificaciones como vistas");


            MilestoneNotification::pending()->update(['shown' => true]);
            $this->loadNotifications();

    }



    public function render()
    {
        return view('livewire.admin-milestone-notifier');
    }
}
