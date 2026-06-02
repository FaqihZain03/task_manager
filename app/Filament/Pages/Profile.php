<?php

namespace App\Filament\Pages;

use App\Models\ActivityLog;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Livewire\Component;

class Profile extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUser;
    protected static ?string $navigationLabel = 'Profile';
    protected static ?string $title = '';
    protected static ?int $navigationSort = 99;

    public function getView(): string
    {
        return 'filament.pages.profile';
    }

    public function getWidgets(): array { return []; }
    public function getHeaderWidgets(): array { return []; }
    public function getFooterWidgets(): array { return []; }
    protected function getHeaderActions(): array { return []; }

    public static function canAccess(): bool
    {
        return auth()->check();
    }
}