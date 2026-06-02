<?php

namespace App\Filament\Pages;

use App\Models\Assignment;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class SubmissionList extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;
    protected static ?string $navigationLabel = 'Review Submission';
    protected static ?string $title = '';
    protected static ?int $navigationSort = 3;

    public function getView(): string
    {
        return 'filament.pages.submission-list';
    }

    public function getWidgets(): array { return []; }
    public function getHeaderWidgets(): array { return []; }
    public function getFooterWidgets(): array { return []; }
    protected function getHeaderActions(): array { return []; }

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['Admin', 'Manager']);
    }

    public array $submissions = [];
    public string $filterReview = '';

    public function mount(): void
    {
        $this->loadSubmissions();
    }

    public function loadSubmissions(): void
    {
        $this->submissions = Assignment::with(['task', 'user', 'assignedBy'])
            ->where('status', 'waiting_revision')
            ->orWhere('submission_file', '!=', null)
            ->when($this->filterReview, fn($q) => $q->where('review_status', $this->filterReview))
            ->latest('submitted_at')
            ->get()
            ->toArray();
    }

    public function updatedFilterReview(): void
    {
        $this->loadSubmissions();
    }
}