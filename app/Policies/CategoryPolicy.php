<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    /**
     * Hanya pemilik yang boleh melihat kategori.
     */
    public function view(User $user, Category $category): bool
    {
        return $category->user()->is($user);
    }

    /**
     * Hanya pemilik yang boleh mengubah kategori.
     */
    public function update(User $user, Category $category): bool
    {
        return $category->user()->is($user);
    }

    /**
     * Hanya pemilik yang boleh menghapus kategori.
     */
    public function delete(User $user, Category $category): bool
    {
        return $category->user()->is($user);
    }
}
