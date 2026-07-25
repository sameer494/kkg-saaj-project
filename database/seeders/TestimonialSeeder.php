<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'farmer_name' => 'Mohammad Sarfraz',
                'village' => 'Saaj',
                'crop' => 'Wheat & Maize',
                'testimonial' => 'KKG Saaj ne meri zindagi badal di. 50% subsidy par beej aur fertilizer milta hai. PM-KISAN ka paisa seedha bank mein aata hai. Mehtab bhai ne poori madad ki.',
                'rating' => 5,
            ],
            [
                'farmer_name' => 'Gulzar Ahmed',
                'village' => 'Thanamandi',
                'crop' => 'Apple',
                'testimonial' => 'I got my soil tested for free and received a Soil Health Card. The recommendations helped me reduce fertilizer costs by 30%. The technical advice on apple orchard management was excellent.',
                'rating' => 5,
            ],
            [
                'farmer_name' => 'Raja Khan',
                'village' => 'Palma',
                'crop' => 'Paddy & Vegetables',
                'testimonial' => 'KCC loan got approved within 2 weeks. The interest rate is only 4%. Now I can buy quality seeds and fertilizers on time without borrowing from moneylenders.',
                'rating' => 5,
            ],
            [
                'farmer_name' => 'Abdul Razak',
                'village' => 'Kotranka',
                'crop' => 'Maize',
                'testimonial' => 'Pehle beej bahar se mangwana padta tha, ab sab kuch yahan mil jata hai. Subsidy wala daam bahut accha hai. Brush cutter bhi 50% subsidy par liya hai.',
                'rating' => 5,
            ],
            [
                'farmer_name' => 'Shabir Ahmed',
                'village' => 'Saaj',
                'crop' => 'Mustard',
                'testimonial' => 'The weather updates and crop calendar on the board help me plan my farming activities. The staff is very helpful and explains everything in simple language.',
                'rating' => 4,
            ],
        ];

        foreach ($testimonials as $i => $t) {
            Testimonial::updateOrCreate(
                ['farmer_name' => $t['farmer_name']],
                array_merge($t, ['is_active' => true, 'sort_order' => $i])
            );
        }
    }
}
