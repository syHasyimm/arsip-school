<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Surat Keputusan', 'slug' => 'surat-keputusan', 'icon' => 'document-text', 'sort_order' => 1],
            ['name' => 'Ijazah', 'slug' => 'ijazah', 'icon' => 'academic-cap', 'sort_order' => 2],
            ['name' => 'Sertifikat Pelatihan', 'slug' => 'sertifikat-pelatihan', 'icon' => 'certificate', 'sort_order' => 3],
            ['name' => 'Surat Tugas', 'slug' => 'surat-tugas', 'icon' => 'briefcase', 'sort_order' => 4],
            ['name' => 'Lainnya', 'slug' => 'lainnya', 'icon' => 'folder', 'sort_order' => 5],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
