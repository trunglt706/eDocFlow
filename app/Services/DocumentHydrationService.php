<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\DocumentTemplate;
use App\Models\User;

final class DocumentHydrationService
{
    public function hydrate(DocumentTemplate $template, User $user): string
    {
        $html = (string) $template->content_template;

        $result = preg_replace_callback('/{{\s*([a-z0-9_.]+)\s*}}/i', function (array $matches) use ($user): string {
            $placeholder = $matches[1];

            if (str_starts_with($placeholder, 'user.')) {
                $path = substr($placeholder, 5);
                $value = $this->resolveUserPath($user, $path);
            } else {
                $value = '';
            }

            $escaped = htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

            $dataAttr = htmlspecialchars($placeholder, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

            return '<span contenteditable="false" data-sys-var="' . $dataAttr . '">' . $escaped . '</span>';
        }, $html);

        return $result ?: '';
    }

    private function resolveUserPath(User $user, string $path): string
    {
        $parts = explode('.', $path);
        $value = $user;

        foreach ($parts as $part) {
            if ($value === null) {
                return '';
            }

            if (is_object($value)) {
                if (isset($value->{$part})) {
                    $value = $value->{$part};
                    continue;
                }

                if (method_exists($value, $part)) {
                    try {
                        $value = $value->{$part}();
                        continue;
                    } catch (\Throwable) {
                    }
                }

                if (method_exists($value, 'getAttribute')) {
                    $tmp = $value->getAttribute($part);
                    if ($tmp !== null) {
                        $value = $tmp;
                        continue;
                    }
                }
            }

            return '';
        }

        return (string) $value;
    }
}
