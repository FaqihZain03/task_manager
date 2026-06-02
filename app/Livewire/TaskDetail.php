<?php

namespace App\Livewire;

use App\Models\Assignment;
use App\Models\TaskComment;
use App\Models\ActivityLog;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Services\NotificationService;

class TaskDetail extends Component
{
    use WithFileUploads;

    public Assignment $assignment;
    public $comment = '';
    public $submissionFile;
    public $submissionNote = '';
    public $progressPercentage = 0;
    public $status = 'not_started';

    public function mount(Assignment $assignment)
    {
        $this->assignment         = $assignment;
        $this->progressPercentage = $assignment->progress_percentage;
        $this->status             = $assignment->status;
        $this->submissionNote     = $assignment->submission_note ?? '';
    }

    public function addComment()
    {
        $this->validate(['comment' => 'required|min:2']);

        TaskComment::create([
            'assignment_id' => $this->assignment->id,
            'user_id'       => auth()->id(),
            'comment'       => $this->comment,
        ]);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'menambahkan komentar pada task',
            'description' => $this->assignment->task->title,
        ]);

        $this->comment = '';
        $this->assignment->load('comments.user');
    }

    public function submitTask()
    {
        $this->validate([
            'submissionFile' => 'required|file|max:10240',
            'submissionNote' => 'nullable|string',
        ]);

        $path = $this->submissionFile->store('submissions', 'public');

        
        $this->assignment->update([
            'submission_file'     => $path,
            'submission_note'     => $this->submissionNote,
            'status'              => 'waiting_revision',
            'progress'            => 'revision',
            'progress_percentage' => 100,
            'submitted_at'        => now(),
            'review_status'       => 'pending', 
            'review_note'         => null,          
            'reviewed_by'         => null,
            'reviewed_at'         => null,
        ]);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'mengumpulkan tugas',
            'description' => $this->assignment->task->title,
        ]);

        $this->status             = 'waiting_revision';
        $this->progressPercentage = 100;
        $this->submissionFile     = null;
        $this->submissionNote     = '';

        NotificationService::newSubmission(
            managerId:    $this->assignment->assigned_by,
            employeeName: auth()->user()->name,
            taskTitle:    $this->assignment->task->title,
            assignmentId: $this->assignment->id
        );

        session()->flash('success', 'Tugas berhasil dikumpulkan! Menunggu review dari Manager.');
        $this->assignment->refresh();
    }

    public function updateProgress()
    {
        $this->assignment->update([
            'progress_percentage' => $this->progressPercentage,
            'status'              => $this->status,
        ]);

        session()->flash('success', 'Progress berhasil diupdate!');
        $this->assignment->refresh();
    }

    public function render()
    {
        return view('livewire.task-detail');
    }
}