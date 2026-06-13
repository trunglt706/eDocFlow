<?php
declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Document;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface DocumentRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator;

    public function find(int $id): ?Document;

    public function create(array $data): Document;

    public function update(Document $document, array $data): bool;

    public function delete(Document $document): bool;

    public function listByStatus(string $status): Collection;
}
