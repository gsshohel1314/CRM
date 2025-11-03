<?php

namespace App\Policies;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class LeadPolicy
{
    /**
     * Every user can see lead list
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Every user can create new lead
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Only the lead owner can update it
     */
    public function update(User $user, Lead $lead): bool
    {
        return $user->id === $lead->user_id;
    }

    /**
     * Only the lead owner can delete it.
     */
    public function delete(User $user, Lead $lead): bool
    {
        return $user->id === $lead->user_id;
    }
}
