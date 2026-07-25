<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'Agricultural Inputs',
                'icon' => 'bi-flower1',
                'description' => 'All kinds of seeds, fertilizers, pesticides, insecticides & agricultural tools available on 50% subsidy.',
                'details' => "We provide:\n• Certified seeds: Paddy Seed, Hybrid Maize, Wheat Seed\n• Quality fertilizers: Urea (46% N), DAP, NPK, MOP\n• Pesticides and insecticides (chemical & bio)\n• Agricultural tools & implements (shovels, hoes, etc.)\n• Agricultural machinery\n\nAll products available on 50% subsidy under HADP. Sourced from authorized dealers ensuring genuine quality.",
                'sort_order' => 1,
            ],
            [
                'title' => 'Government Schemes & Online Services',
                'icon' => 'bi-bank',
                'description' => 'Registration & assistance for PM-KISAN, subsidy schemes, KCC loans, and all online services under one roof.',
                'details' => "We help farmers with:\n• PM-KISAN registration and verification\n• Kisan Credit Card (KCC) loan applications\n• Subsidy scheme registrations\n• JKSSB scheme assistance\n• All types of online form filling & submissions\n\nHamare paas saari online services hain!",
                'sort_order' => 2,
            ],
            [
                'title' => 'Technical Advice',
                'icon' => 'bi-chat-dots',
                'description' => 'Expert guidance on crop selection, disease prevention, pest management, and modern farming techniques.',
                'details' => "Our advisory services include:\n• Crop selection based on soil and climate\n• Disease and pest identification & control\n• Modern irrigation techniques (drip, sprinkler)\n• Organic farming guidance\n• Post-harvest management\n• Agricultural extension training programs",
                'sort_order' => 3,
            ],
            [
                'title' => 'Weather & Market Info',
                'icon' => 'bi-cloud-sun',
                'description' => 'Real-time weather forecasts, market prices, and agricultural advisories to help farmers plan better.',
                'details' => "We provide:\n• Daily and weekly weather forecasts\n• Extreme weather alerts (frost, hailstorm, heavy rain)\n• Mandi (market) prices for major crops\n• Best time to sell guidance\n• Crop calendar and sowing advisories\n• WhatsApp alerts on important updates",
                'sort_order' => 4,
            ],
            [
                'title' => 'Additional Services',
                'icon' => 'bi-bag-check',
                'description' => 'Photostat & lamination, mobile recharge, ATM services, and other daily-use facilities for farmers.',
                'details' => "Beyond agriculture, we also offer:\n• Photostat (Xerox) & lamination services\n• Mobile recharge for all networks\n• ATM / banking services\n• All types of online services\n\nMaking life easier for the farming community — everything in one place!",
                'sort_order' => 5,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => Str::slug($service['title'])],
                array_merge($service, ['is_active' => true])
            );
        }
    }
}
