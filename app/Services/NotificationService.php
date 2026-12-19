<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\Project;
use App\Models\User;

class NotificationService
{
    public function notifyUser(
        User $user,
        ?Project $project,
        string $type,
        string $title,
        string $message,
        ?string $actionUrl = null
    ): AppNotification {
        return AppNotification::query()->create([
            'project_id' => $project?->id,
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'is_read' => false,
        ]);
    }

    public function notifyProjectMembers(
        Project $project,
        string $type,
        string $title,
        string $message,
        ?string $actionUrl = null
    ): void {
        $memberIds = $project->projectMembers()->pluck('user_id')->push($project->owner_id)->unique();

        foreach ($memberIds as $userId) {
            AppNotification::query()->create([
                'project_id' => $project->id,
                'user_id' => $userId,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'action_url' => $actionUrl,
                'is_read' => false,
            ]);
        }
    }
}
