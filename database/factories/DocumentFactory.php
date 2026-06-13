<?php
declare(strict_types=1);

namespace Database\Factories;

use App\Enums\DocumentStatus;
use App\Models\Document;
use Database\Factories\DocumentTemplateFactory;
use Illuminate\Database\Eloquent\Factories\Factory;

final class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition(): array
    {
        $template = DocumentTemplateFactory::new();

        return [
            'template_id' => $template,
            'user_id' => 1,
            'department_id' => null,
            'title' => $this->faker->sentence(4),
            'content_html' => '<p>' . $this->faker->paragraph() . '</p>',
            'status' => DocumentStatus::PENDING->value,
            'submitted_at' => null,
        ];
    }
}
