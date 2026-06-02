<?php

namespace App\Filament\Resources\Assignments\Pages;

use App\Filament\Resources\Assignments\AssignmentResource;
use App\Models\ActivityLog;
use App\Models\Task;
use App\Services\NotificationService;
use Filament\Resources\Pages\CreateRecord;

class CreateAssignment extends CreateRecord
{
    protected static string $resource = AssignmentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['assigned_by'] = auth()->id();
        return $data;
    }

    protected function afterCreate(): void
    {
        $assignment = $this->record;
        $task       = Task::find($assignment->task_id);

        
        NotificationService::assignTask(
            employeeId:   $assignment->user_id,
            taskTitle:    $task->title ?? 'Task',
            assignmentId: $assignment->id
        );

        
        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'menugaskan task ke employee',
            'description' => $task->title ?? '-',
        ]);
    }
}