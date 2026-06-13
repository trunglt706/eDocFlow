<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\DocumentCategory;
use App\Repositories\Contracts\DocumentCategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

final class EloquentDocumentCategoryRepository implements DocumentCategoryRepositoryInterface
{
    public function all(array $filters = []): Collection
    {
        $query = DocumentCategory::query();

        if (isset($filters['is_active'])) {
            $query->where('is_active', (bool) $filters['is_active']);
        }

        return $query->get();
    }

    public function find(int $id): ?DocumentCategory
    {
        return DocumentCategory::find($id);
    }

    public function findBySlug(string $slug): ?DocumentCategory
    {
        return DocumentCategory::where('slug', $slug)->first();
    }

    public function create(array $data): DocumentCategory
    {
        return DocumentCategory::create($data);
    }

    public function update(DocumentCategory $category, array $data): bool
    {
        return $category->update($data);
    }

    public function delete(DocumentCategory $category): bool
    {
        return $category->delete();
    }
}
