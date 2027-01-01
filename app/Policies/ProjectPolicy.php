<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Project;

class ProjectPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct() {}
    public function manage(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }
}
