<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\DocumentCategory;
use Illuminate\Database\Seeder;

final class DocumentCategorySeeder extends Seeder
{
    public function run(): void
    {
        DocumentCategory::firstOrCreate([
            'slug' => 'hr',
        ], [
            'name' => 'Human Resources',
            'description' => 'Templates related to HR requests and confirmations.',
            'is_active' => true,
        ]);
    }
}
