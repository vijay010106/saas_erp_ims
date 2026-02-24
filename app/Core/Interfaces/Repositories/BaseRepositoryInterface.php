<?php

namespace App\Core\Interfaces\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
    public function all(): Collection;
    public function find(string $id): ?Model;
    public function create(array $attributes): Model;
    public function update(string $id, array $attributes): bool;
    public function delete(string $id): bool;
}
