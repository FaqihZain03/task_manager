<?php

namespace App\Filament\Pages;

use App\Models\Task;
use App\Models\Assignment;
use App\Models\User;
use App\Models\ActivityLog;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class ManagerTasks extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static ?string $navigationLabel = 'Tasks';
    protected static ?string $title = '';
    protected static ?int $navigationSort = 1;

    public function getView(): string
    {
        return 'filament.pages.manager-tasks';
    }

    public function getWidgets(): array { return []; }
    public function getHeaderWidgets(): array { return []; }
    public function getFooterWidgets(): array { return []; }
    protected function getHeaderActions(): array { return []; }

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['Admin', 'Manager']);
    }

    public array $taskStats = [];
    public array $tasks = [];
    public string $search = '';
    public string $filterStatus = '';

    public function mount(): void
    {
        $this->loadTasks();
    }

    public function loadTasks(): void
    {
        $query = Task::with(['creator', 'assignments.user'])
            ->when($this->search, fn($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->latest();

        $allTasks = $query->get();

        $this->taskStats = [
            'total'       => Task::count(),
            'todo'        => Task::where('status', 'pending')->count(),
            'in_progress' => Task::where('status', 'in_progress')->count(),
            'completed'   => Task::where('status', 'completed')->count(),
        ];

        $this->tasks = $allTasks->toArray();
    }

    public function updatedSearch(): void
    {
        $this->loadTasks();
    }

    public function updatedFilterStatus(): void
    {
        $this->loadTasks();
    }

    public function deleteTask(int $id): void
    {
        $task = Task::findOrFail($id);

        if (!auth()->user()->hasRole('Admin')) {
            return;
        }

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'menghapus task',
            'description' => $task->title,
        ]);

        $task->delete();
        $this->loadTasks();
    }
}