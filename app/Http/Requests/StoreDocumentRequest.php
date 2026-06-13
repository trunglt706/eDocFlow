<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'template_id' => ['required', 'integer', 'exists:document_templates,id'],
            'content_html' => ['required', 'string'],
            'title' => ['sometimes', 'string', 'max:255'],
            'department_id' => ['sometimes', 'nullable', 'integer'],
            'status' => ['sometimes', 'string', 'in:PENDING,APPROVED,REJECTED,CANCELLED'],
            'submitted_at' => ['sometimes', 'nullable', 'date'],
        ];
    }
}
