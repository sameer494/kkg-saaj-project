<?php

namespace Database\Seeders;

use App\Models\Scheme;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SchemeSeeder extends Seeder
{
    public function run(): void
    {
        $schemes = [
            [
                'title' => 'PM-KISAN (Pradhan Mantri Kisan Samman Nidhi)',
                'description' => 'A central sector scheme providing income support of ₹6,000 per year to all landholding farmer families in three equal installments.',
                'eligibility' => "• All landholding farmer families\n• Cultivable land in the name of the farmer\n• Exclusion categories: institutional farmers, former/present holders of constitutional posts, government employees above Group D, income tax payers, professionals",
                'benefits' => "• ₹6,000 per year in three installments of ₹2,000 each\n• Direct benefit transfer (DBT) to bank account\n• Financial support for agricultural inputs and family needs",
            ],
            [
                'title' => 'Kisan Credit Card (KCC)',
                'description' => 'A scheme to provide adequate and timely credit support to farmers for their cultivation needs, post-harvest expenses, and agricultural-related requirements.',
                'eligibility' => "• All farmers — individual or joint borrowers who are owners of cultivable land\n• Tenant farmers, oral lessees, and sharecroppers\n• Self Help Groups (SHGs) or Joint Liability Groups (JLGs) of farmers\n• No upper age limit",
                'benefits' => "• Short-term credit for crop cultivation\n• Up to ₹3 lakh at 4% interest rate (with subvention)\n• Coverage for post-harvest expenses\n• Investment credit for agriculture-related activities\n• Interest subvention of 1.5% and prompt repayment incentive of 3%",
            ],
            [
                'title' => 'Pradhan Mantri Fasal Bima Yojana (PMFBY)',
                'description' => 'A crop insurance scheme that provides financial support to farmers suffering crop loss or damage due to natural calamities, pests, and diseases.',
                'eligibility' => "• All farmers including sharecroppers and tenant farmers growing notified crops in notified areas\n• Loanee farmers are enrolled compulsorily\n• Non-loanee farmers can enroll voluntarily",
                'benefits' => "• Comprehensive risk coverage for crop loss\n• Coverage against natural calamities, pests & diseases\n• Low premium rates (1.5% for Rabi, 2% for Kharif, 5% for commercial/horticulture crops)\n• Quick claim settlement through DBT",
            ],
            [
                'title' => 'Soil Health Card Scheme',
                'description' => 'A scheme to provide farmers with information on the nutrient status of their soil along with recommendations on appropriate dosage of nutrients for improved soil health and fertility.',
                'eligibility' => "• All farmers in India\n• Free of cost for all landholding farmers\n• Issued every 2 years",
                'benefits' => "• Free soil testing and analysis\n• Detailed report on macro and micro-nutrients\n• Crop-specific fertilizer recommendations\n• Helps reduce unnecessary fertilizer expenditure\n• Improves crop yield through balanced nutrient use",
            ],
            [
                'title' => 'Sub-Mission on Agricultural Mechanization (SMAM)',
                'description' => 'A scheme to promote agricultural mechanization among farmers for increasing productivity and reducing drudgery in farming operations.',
                'eligibility' => "• Individual farmers\n• Farmer Producer Organizations (FPOs)\n• Self Help Groups (SHGs)\n• Cooperative societies of farmers\n• Custom Hiring Centres (CHCs)",
                'benefits' => "• Up to 40-50% subsidy on purchase of agricultural machinery\n• Financial assistance for establishing Custom Hiring Centres\n• Training on use of modern farm equipment\n• Promotion of farm machinery through demonstrations",
            ],
            [
                'title' => 'Micro Irrigation Fund',
                'description' => 'A scheme to facilitate the installation of micro-irrigation systems (drip and sprinkler) to enhance water use efficiency and increase crop productivity.',
                'eligibility' => "• Individual farmers\n• Farmer groups, SHGs, FPOs\n• Farmers in water-stressed areas get priority\n• Available for all notified crops",
                'benefits' => "• 55% subsidy on micro-irrigation systems\n• Up to 90% subsidy for small and marginal farmers\n• Water savings of 30-50%\n• Increased crop productivity and fertilizer efficiency\n• Reduced electricity and labour costs",
            ],
        ];

        foreach ($schemes as $scheme) {
            Scheme::updateOrCreate(
                ['slug' => Str::slug($scheme['title'])],
                array_merge($scheme, ['is_active' => true])
            );
        }
    }
}
