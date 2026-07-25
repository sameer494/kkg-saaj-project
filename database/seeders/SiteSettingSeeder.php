<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // ===== HERO SECTION =====
            ['key' => 'hero_badge', 'value' => 'HADP — Holistic Agriculture Development Programme', 'group' => 'hero', 'label' => 'Hero Badge Text', 'type' => 'text'],
            ['key' => 'hero_title', 'value' => 'Kisan Ka Saath, Khushhaal Kal Ka Vaada', 'group' => 'hero', 'label' => 'Hero Main Title', 'type' => 'text'],
            ['key' => 'hero_subtitle', 'value' => 'One-Stop Service Centre for all your agricultural needs — government schemes, quality inputs, technical advice, weather updates and market access, all under one roof.', 'group' => 'hero', 'label' => 'Hero Subtitle', 'type' => 'textarea'],
            ['key' => 'hero_btn1_text', 'value' => 'Register Now', 'group' => 'hero', 'label' => 'Hero Button 1 Text', 'type' => 'text'],
            ['key' => 'hero_btn1_link', 'value' => '/schemes', 'group' => 'hero', 'label' => 'Hero Button 1 Link', 'type' => 'text'],
            ['key' => 'hero_btn2_text', 'value' => 'Our Services', 'group' => 'hero', 'label' => 'Hero Button 2 Text', 'type' => 'text'],
            ['key' => 'hero_btn2_link', 'value' => '/services', 'group' => 'hero', 'label' => 'Hero Button 2 Link', 'type' => 'text'],

            // ===== ABOUT / INTRO SECTION =====
            ['key' => 'about_title', 'value' => 'About Kisan Khidmat Ghar', 'group' => 'about', 'label' => 'About Section Title', 'type' => 'text'],
            ['key' => 'about_subtitle', 'value' => 'Bringing government services and agricultural support directly to farmers at the Panchayat level.', 'group' => 'about', 'label' => 'About Subtitle', 'type' => 'textarea'],
            ['key' => 'about_p1', 'value' => 'Kisan Khidmat Ghar (KKG) Saaj is a one-stop service center established under the Holistic Agriculture Development Programme (HADP) to provide farmers with a comprehensive range of services related to agriculture and allied sectors under one roof.', 'group' => 'about', 'label' => 'About Paragraph 1', 'type' => 'textarea'],
            ['key' => 'about_p2', 'value' => 'Run by Mehtab Bhatti, our center provides all kinds of seeds, pesticides, fertilizers, insecticides, and agricultural machinery & tools — available on 50% subsidy. We also offer online services including PM-KISAN registration, subsidy schemes, KCC loans, and more.', 'group' => 'about', 'label' => 'About Paragraph 2', 'type' => 'textarea'],
            ['key' => 'about_p3', 'value' => 'We bring together the services of the Agriculture Department and related departments — including Horticulture and Animal Husbandry — at one convenient location close to the farming community.', 'group' => 'about', 'label' => 'About Paragraph 3', 'type' => 'textarea'],

            // ===== STATS SECTION =====
            ['key' => 'stat1_number', 'value' => '5', 'group' => 'stats', 'label' => 'Stat 1 Number', 'type' => 'text'],
            ['key' => 'stat1_label', 'value' => 'Core Services', 'group' => 'stats', 'label' => 'Stat 1 Label', 'type' => 'text'],
            ['key' => 'stat2_number', 'value' => '6+', 'group' => 'stats', 'label' => 'Stat 2 Number', 'type' => 'text'],
            ['key' => 'stat2_label', 'value' => 'Govt. Schemes', 'group' => 'stats', 'label' => 'Stat 2 Label', 'type' => 'text'],
            ['key' => 'stat3_number', 'value' => '50%', 'group' => 'stats', 'label' => 'Stat 3 Number', 'type' => 'text'],
            ['key' => 'stat3_label', 'value' => 'Subsidy on Inputs', 'group' => 'stats', 'label' => 'Stat 3 Label', 'type' => 'text'],
            ['key' => 'stat4_label', 'value' => 'One-Stop for All', 'group' => 'stats', 'label' => 'Stat 4 Label', 'type' => 'text'],

            // ===== SERVICES SECTION =====
            ['key' => 'services_title', 'value' => 'Our Core Services', 'group' => 'services', 'label' => 'Services Section Title', 'type' => 'text'],
            ['key' => 'services_subtitle', 'value' => 'Everything a farmer needs, under one roof', 'group' => 'services', 'label' => 'Services Subtitle', 'type' => 'text'],

            // ===== SCHEMES SECTION =====
            ['key' => 'schemes_title', 'value' => 'Government Schemes', 'group' => 'schemes', 'label' => 'Schemes Section Title', 'type' => 'text'],
            ['key' => 'schemes_subtitle', 'value' => 'Register for government schemes and avail benefits', 'group' => 'schemes', 'label' => 'Schemes Subtitle', 'type' => 'text'],

            // ===== CTA SECTION =====
            ['key' => 'cta_title', 'value' => 'Ready to Get Started?', 'group' => 'cta', 'label' => 'CTA Title', 'type' => 'text'],
            ['key' => 'cta_text', 'value' => 'Visit our centre or register online to access all services and government schemes.', 'group' => 'cta', 'label' => 'CTA Text', 'type' => 'textarea'],
            ['key' => 'cta_btn_text', 'value' => 'Register Now', 'group' => 'cta', 'label' => 'CTA Button Text', 'type' => 'text'],
            ['key' => 'cta_btn_link', 'value' => '/schemes', 'group' => 'cta', 'label' => 'CTA Button Link', 'type' => 'text'],

            // ===== CONTACT INFO =====
            ['key' => 'contact_phone1', 'value' => '+91 70065 96673', 'group' => 'contact', 'label' => 'Phone Number 1', 'type' => 'text'],
            ['key' => 'contact_phone2', 'value' => '+91 70065 96673', 'group' => 'contact', 'label' => 'Phone Number 2', 'type' => 'text'],
            ['key' => 'contact_phone3', 'value' => '+91 91495 07884', 'group' => 'contact', 'label' => 'Phone Number 3', 'type' => 'text'],
            ['key' => 'contact_email', 'value' => 'mehtabbhatti682@gmail.com', 'group' => 'contact', 'label' => 'Email Address', 'type' => 'text'],
            ['key' => 'contact_address', 'value' => 'Kisan Khidmat Ghar, Saaj B, Near Elite Public Higher Secondary School, Thanamandi, Rajouri, Jammu & Kashmir – 185212', 'group' => 'contact', 'label' => 'Address', 'type' => 'textarea'],
            ['key' => 'contact_hours', 'value' => 'Mon–Sat: 9 AM – 5 PM', 'group' => 'contact', 'label' => 'Working Hours', 'type' => 'text'],
            ['key' => 'contact_whatsapp', 'value' => '917006596673', 'group' => 'contact', 'label' => 'WhatsApp Number', 'type' => 'text'],

            // ===== MARQUEE TICKER =====
            // Ticker is now dynamic: weather from Open-Meteo + admin announcements + WhatsApp rates link.
            // These settings are kept for backwards compat but no longer drive the ticker.

            // ===== HERO BACKGROUND =====
            ['key' => 'hero_video', 'value' => '', 'group' => 'hero', 'label' => 'Hero Video 1 (leave blank for default)', 'type' => 'image'],
            ['key' => 'hero_video2', 'value' => '', 'group' => 'hero', 'label' => 'Hero Video 2 (leave blank for default)', 'type' => 'image'],
            ['key' => 'hero_video3', 'value' => '', 'group' => 'hero', 'label' => 'Hero Video 3 (leave blank for default)', 'type' => 'image'],
            ['key' => 'hero_poster', 'value' => '', 'group' => 'hero', 'label' => 'Hero Poster Image (leave blank for default)', 'type' => 'image'],

            // ===== FOOTER =====
            ['key' => 'footer_tagline', 'value' => 'Aapka Vishwas, Hamari Pehchaan', 'group' => 'footer', 'label' => 'Footer Tagline', 'type' => 'text'],
            ['key' => 'footer_about', 'value' => 'Kisan Khidmat Ghar Saaj — your one-stop agricultural service center at the Panchayat level. Run by Mehtab Bhatti under HADP.', 'group' => 'footer', 'label' => 'Footer About Text', 'type' => 'textarea'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
