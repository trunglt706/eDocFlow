<?php
declare(strict_types=1);

namespace App\Observers;

use App\Models\Document;
use Illuminate\Support\Facades\Log;

final class DocumentObserver
{
    public function created(Document $document): void
    {
        $this->logActivity('created', $document);
    }

    public function updated(Document $document): void
    {
        $this->logActivity('updated', $document);
    }

    private function logActivity(string $action, Document $document): void
    {
        $changes = $document->getChanges();
        $original = $document->getOriginal();

        $payload = [
            'action' => $action,
            'model' => get_class($document),
            'id' => $document->getKey(),
            'changes' => $changes,
            'original' => array_intersect_key($original, $changes),
        ];

        if (function_exists('activity')) {
            try {
                activity()
                    ->performedOn($document)
                    ->withProperties($payload)
                    ->log('document.' . $action);
                return;
            } catch (\Throwable $e) {
                Log::warning('Spatie activity() helper failed: ' . $e->getMessage());
            }
        }

        // Fallback logging if Spatie activitylog is not installed
        Log::info('Document ' . $action, $payload);
    }
}
