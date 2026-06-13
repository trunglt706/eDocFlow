<?php
declare(strict_types=1);

namespace App\Services;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\DocumentTemplate;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;

final class DocumentService
{
    public function __construct(private DocumentHydrationService $hydration)
    {
    }

    /**
     * Create a Document after validating integrity of submitted HTML.
     *
     * @param array $data
     * @return Document
     * @throws AuthorizationException
     */
    public function createDocument(array $data): Document
    {
        if (empty($data['template_id']) || empty($data['user_id']) || empty($data['content_html'])) {
            throw new \InvalidArgumentException('template_id, user_id and content_html are required.');
        }

        $template = DocumentTemplate::findOrFail((int) $data['template_id']);
        $user = User::findOrFail((int) $data['user_id']);

        $submittedHtml = (string) $data['content_html'];

        if (! $this->validateHtmlIntegrity($submittedHtml, $user, $template)) {
            throw new AuthorizationException('Submitted document appears to be tampered with.');
        }

        $document = Document::create([
            'template_id' => $template->getKey(),
            'user_id' => $user->getKey(),
            'department_id' => $data['department_id'] ?? null,
            'title' => $data['title'] ?? $template->title,
            'content_html' => $submittedHtml,
            'status' => $data['status'] ?? DocumentStatus::PENDING->value,
            'submitted_at' => $data['submitted_at'] ?? now(),
        ]);

        return $document;
    }

    /**
     * Validate that all non-editable system spans match the expected hydration.
     *
     * @param string $submittedHtml
     * @param User $user
     * @param DocumentTemplate $template
     * @return bool
     * @throws AuthorizationException
     */
    public function validateHtmlIntegrity(string $submittedHtml, User $user, DocumentTemplate $template): bool
    {
        $expected = $this->hydration->hydrate($template, $user);

        $submittedMap = $this->extractSysVarsFromHtml($submittedHtml);
        $expectedMap = $this->extractSysVarsFromHtml($expected);

        // Ensure the set of system vars match exactly (order-agnostic)
        $submittedKeys = array_keys($submittedMap);
        $expectedKeys = array_keys($expectedMap);
        sort($submittedKeys);
        sort($expectedKeys);

        if ($submittedKeys !== $expectedKeys) {
            throw new AuthorizationException('System variables mismatch.');
        }

        foreach ($expectedMap as $var => $expectedValue) {
            $submittedValue = $submittedMap[$var] ?? null;
            if (! is_string($submittedValue) || $submittedValue !== $expectedValue) {
                throw new AuthorizationException('System variable "' . $var . '" was altered.');
            }
        }

        return true;
    }

    /**
     * Extracts map of data-sys-var => textContent from HTML using DOMDocument
     *
     * @param string $html
     * @return array<string,string>
     */
    private function extractSysVarsFromHtml(string $html): array
    {
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $loaded = $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        if ($loaded === false) {
            return [];
        }

        $xpath = new \DOMXPath($dom);
        $nodes = $xpath->query('//*[@contenteditable="false" and @data-sys-var]');

        $map = [];

        if ($nodes === false) {
            return $map;
        }

        foreach ($nodes as $node) {
            /** @var \DOMElement $node */
            $var = $node->getAttribute('data-sys-var');
            $text = '';

            // Use textContent to get inner text
            $text = $node->textContent ?? '';

            // Normalize whitespace
            $text = preg_replace('/\s+/u', ' ', trim($text));

            $map[$var] = $text;
        }

        return $map;
    }
}
