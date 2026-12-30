<?php

namespace App\Policies;

use App\Models\Recipe;
use App\Models\User;

class RecipePolicy
{
    public function view(?User $user, Recipe $recipe): bool
    {
        if ($recipe->is_active) {
            return true;
        }

        return $user && ($user->id === $recipe->user_id || $user->role === 'admin');
    }

    public function update(User $user, Recipe $recipe): bool
    {
        return $user->id === $recipe->user_id;
    }

    public function delete(User $user, Recipe $recipe): bool
    {
        return $user->id === $recipe->user_id;
    }

    public function like(User $user, Recipe $recipe): bool
    {
        return $recipe->is_active && $user->id !== $recipe->user_id;
    }
}
