<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['text' => 'New seed stock arrived — visit the centre for details', 'icon' => 'bi-seedling', 'sort_order' => 1],
            ['text' => 'Soil testing camp this month — bring your samples', 'icon' => 'bi-clipboard-data', 'sort_order' => 2],
            ['text' => 'PM-KISAN registration open — bring Aadhaar and bank passbook', 'icon' => 'bi-bank', 'sort_order' => 3],
        ];

        foreach ($items as $item) {
            Announcement::firstOrCreate(
                ['text' => $item['text']],
                [
                    'icon' => $item['icon'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}
