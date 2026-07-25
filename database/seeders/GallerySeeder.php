<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $photos = [
            ['file' => 'photo-1.jpg',  'title' => 'Lush Green Farmland Near Saaj',           'category' => 'Farming'],
            ['file' => 'photo-2.jpg',  'title' => 'Wheat Field at Harvest Time',              'category' => 'Harvest'],
            ['file' => 'photo-3.jpg',  'title' => 'Farmer Inspecting Crops',                   'category' => 'Farming'],
            ['file' => 'photo-4.jpg',  'title' => 'Aerial View of Agricultural Fields',        'category' => 'Farming'],
            ['file' => 'photo-6.jpg',  'title' => 'Tractor Working in the Field',              'category' => 'Equipment'],
            ['file' => 'photo-7.jpg',  'title' => 'Vegetable Cultivation',                     'category' => 'Farming'],
            ['file' => 'photo-9.jpg',  'title' => 'Mustard Flower Bloom',                      'category' => 'Farming'],
            ['file' => 'photo-11.jpg', 'title' => 'Terrace Farming in Rajouri Hills',          'category' => 'Farming'],
            ['file' => 'farm-farmland.jpg', 'title' => 'Panoramic View of Saaj Valley',       'category' => 'Community'],
        ];

        foreach ($photos as $photo) {
            $path = 'gallery/' . $photo['file'];
            $fullPath = storage_path('app/public/' . $path);

            if (!file_exists($fullPath)) {
                continue;
            }

            $size = filesize($fullPath);

            Media::updateOrCreate(
                ['file_name' => $photo['file']],
                [
                    'title'     => $photo['title'],
                    'file_path' => $path,
                    'file_name' => $photo['file'],
                    'mime_type' => 'image/jpeg',
                    'file_size' => $size,
                    'category'  => $photo['category'],
                ]
            );
        }
    }
}
