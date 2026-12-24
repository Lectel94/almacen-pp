<?php
// app/Livewire/NotificationsList.php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class NotificationsList extends Component
{
    use WithPagination;

    public $filter = 'all';
    public $search = '';

    protected $paginationTheme = 'tailwind';

    protected $queryString = [
        'filter' => ['except' => 'all'],
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function mount()
    {
        if (!Auth::check() || !Auth::user()->hasRole('Admin')) {
            abort(403, __('store.no_permission'));
        }
    }

    public function getNotifications()
    {
        $query = Auth::user()->notifications()->latest();

        if ($this->filter === 'unread') {
            $query->whereNull('read_at');
        } elseif ($this->filter === 'read') {
            $query->whereNotNull('read_at');
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('data->action', 'like', '%' . $this->search . '%')
                  ->orWhere('data->description', 'like', '%' . $this->search . '%')
                  ->orWhere('data->user_name', 'like', '%' . $this->search . '%');
            });
        }

        return $query->paginate(20);
    }

    public function markAsRead($notificationId)
    {
        $notification = Auth::user()->notifications->where('id', $notificationId)->first();
        if ($notification && $notification->unread()) {
            $notification->markAsRead();
            $this->dispatch('notificationsUpdated');
        }
    }

    public function markAllAsRead()
    {
        $user = Auth::user();
        $user->unreadNotifications->markAsRead();

        $user->load('unreadNotifications');
        $user->load('notifications');

        $this->dispatch('notificationsUpdated');

        $this->dispatch('swal', [
            'title' => __('store.all_notifications_marked'),
            'icon' => 'success',
            'timer' => 3000,
        ]);
    }

    public function deleteNotification($notificationId)
    {
        $notification = Auth::user()->notifications->where('id', $notificationId)->first();
        if ($notification) {
            $notification->delete();
            $this->dispatch('notificationsUpdated');

            $this->dispatch('swal', [
                'title' => __('store.notification_deleted'),
                'icon' => 'success',
                'timer' => 2000,
            ]);
        }
    }

    public function clearAllRead()
    {
        $user = Auth::user();
        $readNotifications = $user->notifications()->whereNotNull('read_at');
        $count = $readNotifications->count();

        $readNotifications->delete();

        $this->dispatch('notificationsUpdated');

        $this->dispatch('swal', [
            'title' => __('store.read_notifications_deleted', ['count' => $count]),
            'icon' => 'success',
            'timer' => 3000,
        ]);
    }

    public function updatedFilter()
    {
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.notifications-list', [
            'notifications' => $this->getNotifications(),
            'unreadCount' => Auth::user()->unreadNotifications->count(),
            'totalCount' => Auth::user()->notifications->count(),
        ]);
    }
}
