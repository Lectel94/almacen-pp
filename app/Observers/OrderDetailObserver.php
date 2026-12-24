<?php
// app/Observers/OrderDetailObserver.php

namespace App\Observers;

use App\Models\OrderDetail;

class OrderDetailObserver
{
    public function created(OrderDetail $orderDetail)
    {
        // Registrar creación en el Order principal
        if ($orderDetail->order) {
            $orderDetail->order->logOrderDetailChange($orderDetail, 'created');
        }
    }

    public function updated(OrderDetail $orderDetail)
    {
        // Registrar actualización en el Order principal
        if ($orderDetail->order) {
            $orderDetail->order->logOrderDetailChange($orderDetail, 'updated');
        }
    }

    public function deleted(OrderDetail $orderDetail)
    {
        // Registrar eliminación en el Order principal
        if ($orderDetail->order) {
            $orderDetail->order->logOrderDetailChange($orderDetail, 'deleted');
        }
    }
}
