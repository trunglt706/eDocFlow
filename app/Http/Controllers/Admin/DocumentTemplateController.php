<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentCategory;
use App\Models\DocumentTemplate;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

final class DocumentTemplateController extends Controller
{
    public function index(): JsonResponse
    {
        $templates = DocumentTemplate::with('category')->paginate(15);

        return response()->json(['data' => $templates]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:document_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'content_template' => ['required', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $template = DocumentTemplate::create($validated);

        return response()->json(['data' => $template], 201);
    }

    public function show(int $id): JsonResponse
    {
        $template = DocumentTemplate::with('category')->findOrFail($id);

        return response()->json(['data' => $template]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $template = DocumentTemplate::findOrFail($id);

        $validated = $request->validate([
            'category_id' => ['sometimes', 'integer', 'exists:document_categories,id'],
            'title' => ['sometimes', 'string', 'max:255'],
            'content_template' => ['sometimes', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $template->update($validated);

        return response()->json(['data' => $template]);
    }

    public function destroy(int $id): JsonResponse
    {
        $template = DocumentTemplate::findOrFail($id);
        $template->delete();

        return response()->json([], 204);
    }
}
