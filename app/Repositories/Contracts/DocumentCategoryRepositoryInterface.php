<?php
declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\DocumentCategory;
use Illuminate\Database\Eloquent\Collection;

interface DocumentCategoryRepositoryInterface
{
    public function all(array $filters = []): Collection;

    public function find(int $id): ?DocumentCategory;

    public function findBySlug(string $slug): ?DocumentCategory;

    public function create(array $data): DocumentCategory;

    public function update(DocumentCategory $category, array $data): bool;

    public function delete(DocumentCategory $category): bool;
}
