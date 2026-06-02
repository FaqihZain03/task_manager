<?php

namespace App\Livewire;

use App\Models\Assignment;
use App\Models\ActivityLog;
use App\Services\NotificationService;
use Livewire\Component;

class ReviewSubmission extends Component
{
    public Assignment $assignment;
    public string $reviewNote = '';

    public function mount(Assignment $assignment)
    {
        $this->assignment = $assignment;
        $this->reviewNote = '';
    }

    public function approve(): void
    {
        $this->assignment->update([
            'review_status' => 'approved',
            'review_note'   => $this->reviewNote,
            'reviewed_by'   => auth()->id(),
            'reviewed_at'   => now(),
            'status'        => 'done',
            'progress'      => 'done',
        ]);

        // Notifikasi ke employee
        NotificationService::submissionApproved(
            employeeId:   $this->assignment->user_id,
            taskTitle:    $this->assignment->task->title,
            assignmentId: $this->assignment->id
        );

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'menyetujui submission task',
            'description' => $this->assignment->task->title,
        ]);

        session()->flash('success', 'Submission disetujui! Task selesai.');
        $this->assignment->refresh();
    }

    public function reject(): void
    {
        $this->validate([
            'reviewNote' => 'required|min:5',
        ], [
            'reviewNote.required' => 'Catatan wajib diisi saat menolak.',
            'reviewNote.min'      => 'Catatan minimal 5 karakter.',
        ]);

        $this->assignment->update([
            'review_status' => 'rejected',
            'review_note'   => $this->reviewNote,
            'reviewed_by'   => auth()->id(),
            'reviewed_at'   => now(),
            'status'        => 'revision',
            'progress'      => 'revision',
        ]);

        // Notifikasi ke employee
        NotificationService::submissionRejected(
            employeeId:   $this->assignment->user_id,
            taskTitle:    $this->assignment->task->title,
            note:         $this->reviewNote,
            assignmentId: $this->assignment->id
        );

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'menolak submission task',
            'description' => $this->assignment->task->title,
        ]);

        session()->flash('success', 'Submission ditolak. Employee perlu revisi.');
        $this->assignment->refresh();
    }

    public function render()
    {
        return view('livewire.review-submission');
    }
}