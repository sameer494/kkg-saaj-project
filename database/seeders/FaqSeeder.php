<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            // General
            ['category' => 'General', 'question' => 'What is Kisan Khidmat Ghar (KKG)?', 'answer' => 'Kisan Khidmat Ghar is a one-stop agricultural service centre at the Panchayat level. It provides farmers with government scheme registration, quality seeds and fertilizers at subsidised rates, technical advice, weather information, and CSC (Common Service Centre) services — all under one roof.'],
            ['category' => 'General', 'question' => 'Where is KKG Saaj located?', 'answer' => 'KKG Saaj is located at Saaj village, Thanamandi tehsil, Rajouri district, Jammu & Kashmir — PIN 185212. We are open Monday to Saturday, 9:00 AM to 5:00 PM.'],
            ['category' => 'General', 'question' => 'Do I need to pay for your services?', 'answer' => 'Scheme registration and technical advice are completely FREE. Agricultural inputs (seeds, fertilizers, pesticides) are available at 50% subsidy under HADP. CSC services have nominal government-prescribed fees.'],

            // Government Schemes
            ['category' => 'Government Schemes', 'question' => 'How do I register for PM-KISAN?', 'answer' => 'Visit our centre with your Aadhaar card, land records (Jamabandi/Khatoni), and bank passbook. We will register you for PM-KISAN free of charge. Eligible farmers receive ₹6,000/year in three installments directly in their bank account.'],
            ['category' => 'Government Schemes', 'question' => 'Who is eligible for KCC (Kisan Credit Card)?', 'answer' => 'All farmers who own cultivable land are eligible. You need Aadhaar, land records, bank passbook, and passport photos. The loan is available at just 4% interest rate (after subvention). Visit our centre to apply.'],
            ['category' => 'Government Schemes', 'question' => 'What is PMFBY (crop insurance)?', 'answer' => 'Pradhan Mantri Fasal Bima Yojana provides insurance cover against crop failure due to natural calamities, pests, and diseases. Premium is very low (1.5%-2% of sum insured). Register at our centre before the sowing season.'],
            ['category' => 'Government Schemes', 'question' => 'How can I get a Soil Health Card?', 'answer' => 'Bring a soil sample from your field (about 500g from 5-6 spots mixed together). We test it free of charge and provide a Soil Health Card with personalised nutrient recommendations.'],

            // Inputs
            ['category' => 'Agricultural Inputs', 'question' => 'What inputs are available at KKG Saaj?', 'answer' => 'We stock quality seeds (wheat, maize, paddy, mustard, vegetables), fertilizers (urea, DAP, NPK, vermicompost), pesticides (insecticides, fungicides, herbicides), and agricultural machinery (power tillers, sprayers, brush cutters) — all at 50% subsidy.'],
            ['category' => 'Agricultural Inputs', 'question' => 'What documents do I need to buy subsidised inputs?', 'answer' => 'Bring your Aadhaar card and land documents. The subsidy is available to all farmers registered under HADP. Our staff will help you with the paperwork.'],
            ['category' => 'Agricultural Inputs', 'question' => 'Do you sell organic inputs?', 'answer' => 'Yes, we stock vermicompost, bio-fertilizers, and organic pest control products. We also conduct training workshops on organic farming methods.'],

            // Technical Advice
            ['category' => 'Technical Advice', 'question' => 'Can I get expert advice on crop selection?', 'answer' => 'Yes! Our team provides free guidance on crop selection, pest management, irrigation scheduling, soil health, and modern farming techniques. Visit the centre or call us.'],
            ['category' => 'Technical Advice', 'question' => 'Do you provide weather forecasts?', 'answer' => 'Yes, we display daily weather updates for Saaj/Rajouri on our notice board and website. We also provide crop-specific advisories based on the weather forecast.'],

            // CSC Services
            ['category' => 'CSC Services', 'question' => 'What CSC services are available?', 'answer' => 'We offer Aadhaar enrolment/update, PAN card, passport application, online bill payments, railway/bus tickets, pension schemes, birth/death certificates, and other e-governance services.'],
        ];

        foreach ($faqs as $i => $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                array_merge($faq, ['is_active' => true, 'sort_order' => $i])
            );
        }
    }
}
