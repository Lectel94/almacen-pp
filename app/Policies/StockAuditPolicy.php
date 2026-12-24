<?php
namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class StockAuditPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('audit stock');
    }

    public function view(User $user)
    {
        return $user->hasPermissionTo('audit stock');
    }

    public function reconcile(User $user)
    {
        return $user->hasPermissionTo('reconcile stock');
    }
}
