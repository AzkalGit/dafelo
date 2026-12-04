<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ReviewPolicy
{
    public function create(User $user): bool
    {
        return ! $user->isAdmin();
    }

    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function moderate(User $user, Review $review): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Review $review): Response
    {
        return $this->milikSendiri($user, $review);
    }

    public function delete(User $user, Review $review): Response
    {
        return $this->milikSendiri($user, $review);
    }

    private function milikSendiri(User $user, Review $review): Response
    {
        return $user->id === $review->user_id
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
