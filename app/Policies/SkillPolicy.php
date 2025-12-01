<?php

namespace App\Policies;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SkillPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view the skills list
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Skill $skill): bool
    {
        // All authenticated users can view individual skills
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // All authenticated users can create skills
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Skill $skill): bool
    {
        // All authenticated users can update skills
        // In a real application, you might check if the user is the creator
        // or has specific permissions
        return true;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Skill $skill): bool
    {
        // Only allow deletion of inactive skills
        // This is a business rule example
        if ($skill->is_active) {
            return false;
        }
        
        return true;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Skill $skill): bool
    {
        return true;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Skill $skill): bool
    {
        // Only allow force delete for archived skills
        return $skill->isArchived();
    }
    
    /**
     * Determine whether the user can archive the model.
     */
    public function archive(User $user, Skill $skill): bool
    {
        // Can only archive active, non-archived skills
        return $skill->is_active && !$skill->isArchived();
    }
}
