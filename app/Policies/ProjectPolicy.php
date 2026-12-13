<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function update(User $user, Project $project): bool
    {
        return (int) $user->uid === (int) $project->uid;
    }

    public function delete(User $user, Project $project): bool
    {
        return (int) $user->uid === (int) $project->uid;
    }
}
