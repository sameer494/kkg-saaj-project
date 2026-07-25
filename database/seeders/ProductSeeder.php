<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Seeds
            ['name' => 'Wheat Seed (HD-3086)', 'category' => 'seeds', 'description' => 'High-yielding dwarf wheat variety, resistant to rust. Ideal for Rajouri terrain.'],
            ['name' => 'Maize Seed (Pioneer 30V92)', 'category' => 'seeds', 'description' => 'Hybrid maize seed with high yield potential and disease resistance.'],
            ['name' => 'Paddy Seed (Jhelum)', 'category' => 'seeds', 'description' => 'Premium quality paddy seed suited for J&K climate.'],
            ['name' => 'Mustard Seed (Pusa Bold)', 'category' => 'seeds', 'description' => 'Bold-seeded mustard variety with high oil content.'],

            // Fertilizers
            ['name' => 'Urea (45 kg Bag)', 'category' => 'fertilizers', 'description' => 'Nitrogen fertilizer (46% N). Essential for crop growth.'],
            ['name' => 'DAP (50 kg Bag)', 'category' => 'fertilizers', 'description' => 'Di-Ammonium Phosphate (18-46-0). Key source of phosphorus.'],
            ['name' => 'NPK 10:26:26 (50 kg Bag)', 'category' => 'fertilizers', 'description' => 'Complex fertilizer for balanced nutrition.'],
            ['name' => 'Vermicompost (20 kg)', 'category' => 'fertilizers', 'description' => 'Organic compost rich in nutrients. Improves soil health.'],

            // Pesticides
            ['name' => 'Chlorpyriphos 20% EC', 'category' => 'pesticides', 'description' => 'Insecticide for stem borer and leaf roller control.'],
            ['name' => 'Mancozeb 75% WP', 'category' => 'pesticides', 'description' => 'Fungicide for blight and fungal diseases.'],
            ['name' => 'Glyphosate 41% SL', 'category' => 'pesticides', 'description' => 'Herbicide for weed control in all crops.'],

            // Farm Tools & Sprayers
            ['name' => 'Power Tiller', 'category' => 'farm_tools', 'description' => 'Multi-purpose power tiller for ploughing and harvesting. Subsidy may be available — ask us.'],
            ['name' => 'Spray Pump (Battery)', 'category' => 'farm_tools', 'description' => 'Battery-operated knapsack sprayer with rechargeable battery.'],
            ['name' => 'Brush Cutter', 'category' => 'farm_tools', 'description' => 'Petrol brush cutter for weed management and harvesting.'],
        ];

        foreach ($products as $i => $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                array_merge($product, ['sort_order' => $i, 'is_active' => true])
            );
        }
    }
}
