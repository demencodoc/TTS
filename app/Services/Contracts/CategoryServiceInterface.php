<?php

namespace App\Services\Contracts;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

interface CategoryServiceInterface
{
    public function getAll(): Collection;

    public function create(array $data): Category;

    public function find(Category $category): Category;

    public function update(Category $category, array $data): Category;

    public function delete(Category $category): bool;
}
