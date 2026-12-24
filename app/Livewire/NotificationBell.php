<?php
// app/Livewire/NotificationBell.php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class NotificationBell extends Component
{
    use WithPagination;

    public $unreadCount;
    public $showDropdown = false;
    public $hasNewNotifications = false;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = ['notificationsUpdated' => 'refreshNotifications'];

    public function mount()
    {
        $this->getNotificationCount();
    }

    public function getNotificationCount()
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {
            $this->unreadCount = Auth::user()->unreadNotifications->count();
            $this->hasNewNotifications = $this->unreadCount > 0;
        }
    }

    public function getNotifications()
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {
            return Auth::user()->notifications()->latest()->paginate(8);
        }

        return collect();
    }

    public function toggleDropdown()
    {
        $this->showDropdown = !$this->showDropdown;

        if ($this->showDropdown) {
            $this->refreshNotifications();
        }
    }

    public function markAsRead($notificationId)
    {
        $notification = Auth::user()->notifications->where('id', $notificationId)->first();
        if ($notification && $notification->unread()) {
            $notification->markAsRead();
            $this->refreshNotifications();
        }
    }

    public function markAllAsRead()
    {
        $user = Auth::user();
        $user->unreadNotifications->markAsRead();

        $user->load('unreadNotifications');
        $user->load('notifications');

        $this->refreshNotifications();

        $this->dispatch('swal', [
            'title' => __('store.all_notifications_marked'),
            'icon' => 'success',
            'timer' => 3000,
        ]);
    }

    public function refreshNotifications()
    {
        if (Auth::check()) {
            $user = Auth::user();
            unset($user->unreadNotifications);
            unset($user->notifications);
            $user->load('unreadNotifications', 'notifications');
        }

        $this->getNotificationCount();
        $this->gotoPage(1);
        $this->dispatch('$refresh');
    }

    public function render()
    {
        return view('livewire.notification-bell', [
            'notifications' => $this->showDropdown ? $this->getNotifications() : collect()
        ]);
    }
}
