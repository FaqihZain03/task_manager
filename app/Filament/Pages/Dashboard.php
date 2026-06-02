<?php

namespace App\Filament\Pages;

use App\Models\ActivityLog;
use App\Models\Task;
use App\Models\User;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class Dashboard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = '';
    protected static ?int $navigationSort = 0;

    public function getView(): string
    {
        return 'filament.pages.dashboard';
    }

    public function getWidgets(): array { return []; }
    public function getHeaderWidgets(): array { return []; }
    public function getFooterWidgets(): array { return []; }
    protected function getHeaderActions(): array { return []; }

    public array $stats = [];
    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->hasRole('Admin');
    }

    public function mount(): void
    {
        $totalTasks     = Task::count();
        $completedTasks = Task::where('status', 'completed')->count();
        $inProgress     = Task::where('status', 'in_progress')->count();
        $pendingTasks   = Task::where('status', 'pending')->count();

        $this->stats = [
            'totalUsers'      => User::count(),
            'totalTasks'      => $totalTasks,
            'completedTasks'  => $completedTasks,
            'inProgressTasks' => $inProgress,
            'pendingTasks'    => $pendingTasks,
            'completionRate'  => $totalTasks > 0
                ? round(($completedTasks / $totalTasks) * 100) : 0,
            'adminCount'    => User::role('Admin')->count(),
            'managerCount'  => User::role('Manager')->count(),
            'employeeCount' => User::role('Employee')->count(),
            'recentLogs'    => ActivityLog::with('user')->latest()->take(5)->get()->toArray(),
            'urgentTasks'   => Task::where('status', '!=', 'completed')
                ->whereNotNull('due_date')
                ->orderBy('due_date')
                ->take(3)->get()->toArray(),
            'activeUsers'   => User::latest()->take(5)->get()->toArray(),
        ];
    }
}