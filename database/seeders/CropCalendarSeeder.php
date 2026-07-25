<?php

namespace Database\Seeders;

use App\Models\CropCalendar;
use Illuminate\Database\Seeder;

class CropCalendarSeeder extends Seeder
{
    public function run(): void
    {
        $calendar = [
            // Winter crops — Rabi
            ['month' => 10, 'crop_name' => 'Wheat', 'activity' => 'Sowing', 'advisory' => 'Sow wheat by mid-November. Use 100 kg seed per hectare. Apply basal dose of DAP.'],
            ['month' => 11, 'crop_name' => 'Wheat', 'activity' => 'Irrigation', 'advisory' => 'First irrigation 20-25 days after sowing (Crown Root Initiation stage). Apply urea top dressing.'],
            ['month' => 12, 'crop_name' => 'Wheat', 'activity' => 'Weed Control', 'advisory' => 'Apply 2,4-D herbicide for broadleaf weed control. Monitor for rust disease.'],
            ['month' => 1, 'crop_name' => 'Wheat', 'activity' => 'Fertilizing', 'advisory' => 'Second top dressing of urea. Protect from frost — use light irrigation.'],
            ['month' => 2, 'crop_name' => 'Mustard', 'activity' => 'Harvesting', 'advisory' => 'Harvest mustard when pods turn golden. Wheat still in vegetative stage.'],
            ['month' => 3, 'crop_name' => 'Wheat', 'activity' => 'Pest Control', 'advisory' => 'Monitor for aphids. Apply second irrigation at flowering stage.'],
            ['month' => 4, 'crop_name' => 'Wheat', 'activity' => 'Harvesting', 'advisory' => 'Harvest wheat when grains are hard and golden. Moisture content should be below 14%.'],

            // Summer crops — Kharif
            ['month' => 5, 'crop_name' => 'Maize', 'activity' => 'Land Preparation', 'advisory' => 'Prepare land for maize sowing. Apply FYM (Farm Yard Manure). Check soil moisture.'],
            ['month' => 6, 'crop_name' => 'Maize', 'activity' => 'Sowing', 'advisory' => 'Sow maize with onset of monsoon. Use 20 kg seed per hectare. Apply basal DAP.'],
            ['month' => 6, 'crop_name' => 'Paddy', 'activity' => 'Nursery Preparation', 'advisory' => 'Prepare paddy nursery. Soak seeds for 24 hours before sowing in nursery beds.'],
            ['month' => 7, 'crop_name' => 'Paddy', 'activity' => 'Transplanting', 'advisory' => 'Transplant paddy seedlings (25-30 days old). Maintain 2-3 cm water level.'],
            ['month' => 7, 'crop_name' => 'Maize', 'activity' => 'Weed Control', 'advisory' => 'Apply Atrazine herbicide. Top dress urea 30 days after sowing.'],
            ['month' => 8, 'crop_name' => 'Maize', 'activity' => 'Pest Control', 'advisory' => 'Watch for stem borer. Spray Chlorpyriphos if needed. Monitor fall armyworm.'],
            ['month' => 8, 'crop_name' => 'Paddy', 'activity' => 'Fertilizing', 'advisory' => 'Apply second dose of urea. Maintain proper water management.'],
            ['month' => 9, 'crop_name' => 'Maize', 'activity' => 'Harvesting', 'advisory' => 'Harvest maize when husks dry and grains harden. Dry properly before storage.'],
            ['month' => 9, 'crop_name' => 'Paddy', 'activity' => 'Pest Control', 'advisory' => 'Monitor for blast disease. Maintain water level until grain filling.'],
            ['month' => 10, 'crop_name' => 'Paddy', 'activity' => 'Harvesting', 'advisory' => 'Harvest paddy when 80% grains are golden yellow. Thresh and dry properly.'],

            // Vegetables / horticulture
            ['month' => 3, 'crop_name' => 'Vegetables', 'activity' => 'Sowing', 'advisory' => 'Sow summer vegetables: tomato, brinjal, chilli, okra. Use raised beds.'],
            ['month' => 5, 'crop_name' => 'Apple', 'activity' => 'Plant Care', 'advisory' => 'Monitor for apple scab. Apply Mancozeb spray. Thin fruits for better size.'],
            ['month' => 7, 'crop_name' => 'Apple', 'activity' => 'Harvesting', 'advisory' => 'Begin early apple harvest. Handle carefully to avoid bruising.'],
            ['month' => 11, 'crop_name' => 'Vegetables', 'activity' => 'Sowing', 'advisory' => 'Sow winter vegetables: cabbage, cauliflower, radish, spinach, peas.'],
        ];

        foreach ($calendar as $i => $entry) {
            CropCalendar::updateOrCreate(
                [
                    'month' => $entry['month'],
                    'crop_name' => $entry['crop_name'],
                    'activity' => $entry['activity'],
                ],
                array_merge($entry, ['is_active' => true, 'sort_order' => $i])
            );
        }
    }
}
