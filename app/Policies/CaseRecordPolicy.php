<?php
namespace App\Policies;

use App\Models\{User, CaseRecord};

class CaseRecordPolicy
{
    public function view(User $user, CaseRecord $case): bool
    {
        return $user->is_active && $user->role === User::STAFF_ROLE;
    }

    public function update(User $user, CaseRecord $case): bool
    {
        return $this->view($user, $case);
    }
}
