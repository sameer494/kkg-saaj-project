<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $newsItems = [
            [
                'title' => 'New Batch of High-Quality Wheat Seeds Arrived at KKG Saaj',
                'excerpt' => 'HD-3086 variety wheat seeds now available at subsidised rates under HADP. Visit the centre to know today\'s price!',
                'content' => "We are pleased to announce the arrival of a fresh batch of HD-3086 high-yielding wheat seeds at Kisan Khidmat Ghar, Saaj.\n\nThis variety is specifically recommended for the Rajouri region due to its:\n- High yield potential\n- Resistance to rust and common diseases\n- Drought tolerance\n- Excellent grain quality\n\n**Subsidy:** Available at subsidised rates under HADP. **Contact us for today's price.**\n\n**How to buy:** Visit our centre at Saaj B, Near Elite Public Higher Secondary School, Thanamandi during working hours (Mon-Sat, 9 AM to 5 PM). Bring your Aadhaar card and land documents.\n\nContact us at +91 70065 96673 or WhatsApp for today's price.",
                'is_featured' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'PM-KISAN Registration Open — Get ₹6,000 per Year',
                'excerpt' => 'Register now for PM-KISAN scheme and receive ₹2,000 every 4 months directly in your bank account.',
                'content' => "The Pradhan Mantri Kisan Samman Nidhi (PM-KISAN) scheme provides income support of ₹6,000 per year to all eligible farmer families, paid in three installments of ₹2,000 each.\n\n**Eligibility:**\n- Small and marginal farmers with cultivable land up to 2 hectares\n- Must have Aadhaar linked bank account\n\n**Documents needed:**\n- Aadhaar card\n- Land records (Jamabandi/Khatoni)\n- Bank passbook copy\n\n**Registration:** Visit KKG Saaj centre — we handle the entire registration process for you. The service is completely FREE.\n\nContact: +91 70065 96673",
                'is_featured' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Free Soil Testing Camp on 25th July at Saaj',
                'excerpt' => 'Get your soil tested for free and receive a personalised Soil Health Card with nutrient recommendations.',
                'content' => "A free soil testing camp is being organised at Kisan Khidmat Ghar, Saaj on 25th July 2025.\n\nFarmers can bring soil samples from their fields and get them tested for:\n- pH levels\n- Organic carbon\n- Nitrogen, Phosphorus, Potassium (NPK)\n- Micronutrients\n\nEach farmer will receive a **Soil Health Card** with personalised fertilizer recommendations for their fields.\n\n**How to collect soil sample:**\n1. Dig a V-shaped hole (6 inches deep) at 5-6 spots in your field\n2. Collect soil from the sides of each hole\n3. Mix all samples in a clean bucket\n4. Take about 500g of the mixed soil in a clean cloth bag\n\n**Registration:** No prior registration needed. First come, first served — limited to 100 samples.\n\nContact: +91 70065 96673",
                'is_featured' => false,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'KCC Loan Applications Now Accepted at KKG Saaj',
                'excerpt' => 'Get a Kisan Credit Card with loans at just 4% interest. Apply through our centre — quick processing.',
                'content' => "Kisan Credit Card (KCC) loan applications are now being processed at KKG Saaj.\n\nThe KCC scheme provides short-term loans for agricultural expenses at a subsidised interest rate of just 4% (effective after subvention).\n\n**Loan amount:** Up to ₹3,00,000 based on land holding\n**Interest rate:** 4% (after 3% subvention and prompt repayment incentive)\n\n**Documents needed:**\n- Aadhaar card\n- Land records\n- Bank passbook\n- Passport-size photographs\n\nVisit our centre for free assistance with the entire application process.",
                'is_featured' => false,
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Training on Organic Farming Methods — 15th August',
                'excerpt' => 'Learn vermicomposting, organic pest control, and natural fertilizer preparation at our free workshop.',
                'content' => "A free training workshop on organic farming methods will be conducted at KKG Saaj on 15th August 2025.\n\n**Topics covered:**\n- Vermicomposting setup and maintenance\n- Organic pest control (neem-based, cow urine sprays)\n- Natural fertilizer preparation (Jeevamruth, Panchagavya)\n- Crop rotation for soil health\n- Certification process for organic farming\n\nThe workshop is free for all farmers. Lunch and refreshments will be provided.\n\n**Registration:** Call +91 70065 96673 or visit the centre. Limited to 50 participants.",
                'is_featured' => false,
                'published_at' => now()->subDays(14),
            ],
        ];

        foreach ($newsItems as $item) {
            News::updateOrCreate(
                ['title' => $item['title']],
                array_merge($item, [
                    'slug' => Str::slug($item['title']),
                    'is_published' => true,
                ])
            );
        }
    }
}
