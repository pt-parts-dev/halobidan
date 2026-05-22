<?php

namespace App\Policies;

use App\Models\EducationArticle;
use App\Models\User;

class EducationArticlePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff() || $user->role === 'pasien';
    }

    public function view(User $user, EducationArticle $educationArticle): bool
    {
        return $user->isStaff() || $educationArticle->status === 'published';
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function update(User $user, EducationArticle $educationArticle): bool
    {
        return $user->isStaff();
    }

    public function delete(User $user, EducationArticle $educationArticle): bool
    {
        return $user->isStaff();
    }
}
