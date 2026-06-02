<?php

namespace App\Filament\Pages;

use App\Models\Assignment;
use App\Models\Task;
use App\Models\User;
use App\Models\ActivityLog;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class ManagerDashboard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = '';
    protected static ?int $navigationSort = 0;

    public function getView(): string
    {
        return 'filament.pages.manager-dashboard';
    }

    public function getWidgets(): array { return []; }
    public function getHeaderWidgets(): array { return []; }
    public function getFooterWidgets(): array { return []; }
    protected function getHeaderActions(): array { return []; }

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->hasRole('Manager');
    }

    public array $stats = [];

    public function mount(): void
    {
        $totalTasks     = Task::count();
        $completedTasks = Task::where('status', 'completed')->count();
        $inProgress     = Task::where('status', 'in_progress')->count();
        $pendingTasks   = Task::where('status', 'pending')->count();

        $this->stats = [
            'totalTasks'       => $totalTasks,
            'completedTasks'   => $completedTasks,
            'inProgressTasks'  => $inProgress,
            'pendingTasks'     => $pendingTasks,
            'completionRate'   => $totalTasks > 0
                ? round(($completedTasks / $totalTasks) * 100) : 0,
            'totalAssignments' => Assignment::count(),
            'waitingReview'    => Assignment::where('status', 'waiting_revision')->count(),
            'totalEmployees'   => User::role('Employee')->count(),
            'urgentTasks'      => Task::where('status', '!=', 'completed')
                ->whereNotNull('due_date')
                ->orderBy('due_date')
                ->take(3)->get()->toArray(),
            'recentLogs'       => ActivityLog::with('user')
                ->latest()->take(5)->get()->toArray(),
            'recentSubmissions' => Assignment::with(['task', 'user'])
                ->where('status', 'waiting_revision')
                ->latest('submitted_at')
                ->take(3)->get()->toArray(),
        ];
    }
}