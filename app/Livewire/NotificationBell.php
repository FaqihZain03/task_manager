<?php

namespace App\Livewire;

use App\Models\Notification;
use Livewire\Component;

class NotificationBell extends Component
{
    public $notifications = [];
    public int $unreadCount = 0;
    public bool $showDropdown = false;

    public function mount(): void
    {
        $this->loadNotifications();
    }

    public function loadNotifications(): void
    {
        $this->notifications = Notification::where('user_id', auth()->id())
            ->latest()
            ->take(10)
            ->get()
            ->toArray();

        $this->unreadCount = Notification::where('user_id', auth()->id())
            ->unread()
            ->count();
    }

    public function toggleDropdown(): void
    {
        $this->showDropdown = !$this->showDropdown;
        if ($this->showDropdown) {
            $this->loadNotifications();
        }
    }

    public function markAsRead(int $id): void
    {
        $notif = Notification::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if ($notif) {
            $notif->markAsRead();
        }

        $this->loadNotifications();
    }

    public function markAllAsRead(): void
    {
        Notification::where('user_id', auth()->id())
            ->unread()
            ->update(['read_at' => now()]);

        $this->loadNotifications();
    }

    public function render()
    {
        return view('livewire.notification-bell');
    }
}