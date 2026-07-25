<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            ServiceSeeder::class,
            SchemeSeeder::class,
            CscServiceSeeder::class,
            SiteSettingSeeder::class,
            ProductSeeder::class,
            CropCalendarSeeder::class,
            NewsSeeder::class,
            TestimonialSeeder::class,
            FaqSeeder::class,
            GallerySeeder::class,
            AnnouncementSeeder::class,
        ]);
    }
}
