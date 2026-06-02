<?php

namespace App\Filament\Pages;

use App\Models\Assignment;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class MyTasks extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static ?string $navigationLabel = 'My Task';
    protected static ?string $title = '';
    protected static ?int $navigationSort = 1;

    public function getView(): string
    {
        return 'filament.pages.my-tasks';
    }

    public function getWidgets(): array { return []; }
    public function getHeaderWidgets(): array { return []; }
    public function getFooterWidgets(): array { return []; }
    protected function getHeaderActions(): array { return []; }

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->hasRole('Employee');
    }

    public array $taskStats = [];

    public function mount(): void
    {
        $userId = auth()->id();
        $this->taskStats = [
            'total'       => Assignment::where('user_id', $userId)->count(),
            'todo'        => Assignment::where('user_id', $userId)->where('status', 'not_started')->count(),
            'in_progress' => Assignment::where('user_id', $userId)->where('status', 'on_progress')->count(),
            'completed'   => Assignment::where('user_id', $userId)->where('status', 'done')->count(),
            'assignments' => Assignment::with(['task', 'assignedBy'])
                ->where('user_id', $userId)
                ->latest()->get(),
        ];
    }
}