<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Document;
use App\Repositories\Contracts\DocumentRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class EloquentDocumentRepository implements DocumentRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Document::with(['template', 'user'])->paginate($perPage);
    }

    public function find(int $id): ?Document
    {
        return Document::with(['template', 'user'])->find($id);
    }

    public function create(array $data): Document
    {
        return Document::create($data);
    }

    public function update(Document $document, array $data): bool
    {
        return $document->update($data);
    }

    public function delete(Document $document): bool
    {
        return $document->delete();
    }

    public function listByStatus(string $status): Collection
    {
        return Document::where('status', $status)->with(['template', 'user'])->get();
    }
}
