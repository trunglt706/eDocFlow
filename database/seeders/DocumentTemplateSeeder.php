<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\DocumentCategory;
use App\Models\DocumentTemplate;
use Illuminate\Database\Seeder;

final class DocumentTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $category = DocumentCategory::where('slug', 'hr')->first();

        if (!$category) {
            return;
        }

        DocumentTemplate::firstOrCreate([
            'category_id' => $category->id,
            'title' => 'Đơn xin xác nhận',
        ], [
            'content_template' => <<<'HTML'
<h1>Đơn xin xác nhận</h1>
<p>Kính gửi: {{company.name}}</p>
<p>Tôi tên là: {{user.full_name}}</p>
<p>Nội dung: Yêu cầu xác nhận thông tin để làm thủ tục...</p>
<p>Trân trọng,</p>
<p>{{user.full_name}}</p>
HTML,
            'is_active' => true,
        ]);
    }
}
