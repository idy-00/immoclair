<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VisitRequest;

class VisitRequestPolicy
{
    public function update(User $user, VisitRequest $visit): bool
    {
        return $user->id === $visit->property->user_id;
    }
}
