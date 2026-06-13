<?php
declare(strict_types=1);

namespace Database\Factories;

use App\Models\DocumentTemplate;
use Database\Factories\DocumentCategoryFactory;
use Illuminate\Database\Eloquent\Factories\Factory;

final class DocumentTemplateFactory extends Factory
{
    protected $model = DocumentTemplate::class;

    public function definition(): array
    {
        $title = $this->faker->sentence(3);
        $content = '<p>' . $this->faker->paragraph() . '</p>\n<p>{{user.full_name}}</p>';

        return [
            'category_id' => DocumentCategoryFactory::new(),
            'title' => $title,
            'content_template' => $content,
            'is_active' => true,
        ];
    }
}
