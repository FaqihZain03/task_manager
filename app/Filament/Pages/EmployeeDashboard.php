<?php

namespace App\Filament\Pages;

use App\Models\Assignment;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class EmployeeDashboard extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = '';
    protected static ?int $navigationSort = 0;

    public function getView(): string
    {
        return 'filament.pages.employee-dashboard';
    }

    public function getWidgets(): array { return []; }
    public function getHeaderWidgets(): array { return []; }
    public function getFooterWidgets(): array { return []; }
    protected function getHeaderActions(): array { return []; }

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->hasRole('Employee');
    }

    public array $stats = [];

    public function mount(): void
    {
        $userId = auth()->id();

        $this->stats = [
            'totalTasks'    => Assignment::where('user_id', $userId)->count(),
            'doneTasks'     => Assignment::where('user_id', $userId)->where('status', 'done')->count(),
            'onProgress'    => Assignment::where('user_id', $userId)->where('status', 'on_progress')->count(),
            'waitingReview' => Assignment::where('user_id', $userId)->where('status', 'waiting_revision')->count(),
            'needRevision'  => Assignment::where('user_id', $userId)->where('review_status', 'rejected')->where('status', 'revision')->count(),
            // Task yang perlu direvisi
            'revisionTasks' => Assignment::with(['task', 'reviewedBy'])
                ->where('user_id', $userId)
                ->where('review_status', 'rejected')
                ->where('status', 'revision')
                ->latest('reviewed_at')
                ->get()->toArray(),
            // Task terbaru
            'recentTasks'   => Assignment::with(['task'])
                ->where('user_id', $userId)
                ->latest()
                ->take(5)
                ->get()->toArray(),
        ];
    }
}