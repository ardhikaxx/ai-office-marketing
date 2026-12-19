<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class ActiveProjectService
{
    /**
     * @return Collection<int, Project>
     */
    public function accessibleProjects(User $user): Collection
    {
        if ($user->isAdmin()) {
            return Project::query()->orderByDesc('is_demo')->orderBy('name')->get();
        }

        return Project::query()
            ->where(function ($query) use ($user): void {
                $query->where('owner_id', $user->id)
                    ->orWhereHas('projectMembers', fn ($q) => $q->where('user_id', $user->id));
            })
            ->orderByDesc('is_demo')
            ->orderBy('name')
            ->get();
    }

    public function resolve(User $user): ?Project
    {
        $projects = $this->accessibleProjects($user);

        if ($projects->isEmpty()) {
            return null;
        }

        if ($user->active_project_id) {
            $active = $projects->firstWhere('id', $user->active_project_id);
            if ($active) {
                return $active;
            }
        }

        $first = $projects->first();
        if ($first) {
            $user->forceFill(['active_project_id' => $first->id])->save();
        }

        return $first;
    }

    public function switchTo(User $user, Project $project): bool
    {
        $canAccess = $this->accessibleProjects($user)->contains('id', $project->id);
        if (! $canAccess) {
            return false;
        }

        $user->forceFill(['active_project_id' => $project->id])->save();

        return true;
    }
}
