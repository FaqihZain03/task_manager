<?php

namespace App\Filament\Pages;

use App\Models\Assignment;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class TaskDetail extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;
    protected static ?string $navigationLabel = 'Task Detail';
    protected static bool $shouldRegisterNavigation = false;

    public function getView(): string
    {
        return 'filament.pages.task-detail';
    }

    public function getWidgets(): array { return []; }
    public function getHeaderWidgets(): array { return []; }
    public function getFooterWidgets(): array { return []; }
    protected function getHeaderActions(): array { return []; }

    public ?Assignment $assignment = null;

    public function mount(): void
    {
        $assignmentId = request()->query('assignment');

        if (!$assignmentId) {
            abort(404);
        }

        $this->assignment = Assignment::with(['task', 'assignedBy', 'comments.user'])
            ->findOrFail($assignmentId);

        if (
            $this->assignment->user_id !== auth()->id() &&
            !auth()->user()->hasAnyRole(['Admin', 'Manager'])
        ) {
            abort(403);
        }
    }

    public static function canAccess(): bool
    {
        return auth()->check();
    }
}