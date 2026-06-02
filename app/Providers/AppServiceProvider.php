<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Livewire::component('task-detail', \App\Livewire\TaskDetail::class);
        Livewire::component('review-submission', \App\Livewire\ReviewSubmission::class);
        Livewire::component('notification-bell', \App\Livewire\NotificationBell::class);
        Livewire::component('profile-form', \App\Livewire\ProfileForm::class);
    }
}