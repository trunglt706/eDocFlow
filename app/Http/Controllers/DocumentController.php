<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Models\DocumentTemplate;
use App\Services\DocumentHydrationService;
use App\Services\DocumentService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class DocumentController extends Controller
{
    public function __construct(
        private DocumentHydrationService $hydrationService,
        private DocumentService $documentService,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $documents = $request->user()
            ->documents()
            ->with(['template'])
            ->paginate(15);

        return response()->json(['data' => $documents]);
    }

    public function create(int $templateId): JsonResponse
    {
        $user = auth()->user();

        if ($user === null || ! $user->can('document_create')) {
            throw new AuthorizationException('User does not have permission to create documents.');
        }

        $template = DocumentTemplate::findOrFail($templateId);

        $hydratedHtml = $this->hydrationService->hydrate($template, $user);

        return response()->json([
            'data' => [
                'template' => $template,
                'hydrated_html' => $hydratedHtml,
                'user' => $user->only(['id', 'name', 'email']),
            ],
        ]);
    }

    public function store(StoreDocumentRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($user === null || ! $user->can('document_create')) {
            throw new AuthorizationException('User does not have permission to create documents.');
        }

        $payload = array_merge($request->validated(), [
            'user_id' => $user->getKey(),
        ]);

        $document = $this->documentService->createDocument($payload);

        return response()->json(['data' => $document], 201);
    }
}
