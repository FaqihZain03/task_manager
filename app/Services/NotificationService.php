<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    public static function send(
        int $userId,
        string $title,
        string $message,
        string $type = 'info',
        ?string $url = null
    ): void {
        Notification::create([
            'user_id' => $userId,
            'title'   => $title,
            'message' => $message,
            'type'    => $type,
            'url'     => $url,
        ]);
    }

    public static function assignTask(int $employeeId, string $taskTitle, int $assignmentId): void
    {
        self::send(
            userId:  $employeeId,
            title:   'Task Baru Ditugaskan',
            message: "Kamu mendapat task baru: \"{$taskTitle}\". Segera cek dan kerjakan!",
            type:    'info',
            url:     "/admin/task-detail?assignment={$assignmentId}"
        );
    }

    public static function submissionApproved(int $employeeId, string $taskTitle, int $assignmentId): void
    {
        self::send(
            userId:  $employeeId,
            title:   'Submission Disetujui ✅',
            message: "Selamat! Submission kamu untuk task \"{$taskTitle}\" telah disetujui oleh Manager.",
            type:    'success',
            url:     "/admin/task-detail?assignment={$assignmentId}"
        );
    }

    public static function submissionRejected(int $employeeId, string $taskTitle, string $note, int $assignmentId): void
    {
        self::send(
            userId:  $employeeId,
            title:   'Submission Ditolak ❌',
            message: "Submission kamu untuk task \"{$taskTitle}\" ditolak. Catatan: {$note}",
            type:    'danger',
            url:     "/admin/task-detail?assignment={$assignmentId}"
        );
    }

    public static function newSubmission(int $managerId, string $employeeName, string $taskTitle, int $assignmentId): void
    {
        self::send(
            userId:  $managerId,
            title:   'Submission Baru Masuk',
            message: "{$employeeName} telah mengumpulkan task \"{$taskTitle}\". Silakan review!",
            type:    'warning',
            url:     "/admin/review-submission?assignment={$assignmentId}"
        );
    }
}