<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Editable category list — change names / add / remove here.
     * Each entry: key => [label, icon, description]
     */
    private const CATEGORIES = [
        'seeds'       => ['label' => 'Seeds',              'icon' => 'bi-flower1',    'desc' => 'Certified quality seeds for major crops'],
        'fertilizers' => ['label' => 'Fertilizers',        'icon' => 'bi-bag-check',  'desc' => 'Soil nutrients and growth supplements'],
        'pesticides'  => ['label' => 'Pesticides & Sprays','icon' => 'bi-spray-can',  'desc' => 'Pest, disease, and weed control'],
        'tools'       => ['label' => 'Farm Tools & Sprayers','icon' => 'bi-tools',   'desc' => 'Hand tools, sprayers, and equipment'],
        'feed'        => ['label' => 'Animal Feed',        'icon' => 'bi-egg',        'desc' => 'Cattle, poultry, and livestock feed'],
    ];

    /**
     * Sample catalog items per category.
     * Each item: [name, description]
     * Replace [EDIT: ...] placeholders with your real stock.
     */
    private const SAMPLE_ITEMS = [
        'seeds' => [
            ['name' => '[EDIT: Wheat Seed Variety]',       'desc' => 'High-yielding wheat seed variety'],
            ['name' => '[EDIT: Maize Seed Variety]',       'desc' => 'Hybrid maize seed for the region'],
            ['name' => '[EDIT: Mustard Seed]',             'desc' => 'Quality mustard seed'],
            ['name' => '[EDIT: Vegetable Seed Pack]',      'desc' => 'Seasonal vegetable seed packets'],
        ],
        'fertilizers' => [
            ['name' => '[EDIT: Urea / Fertilizer]',        'desc' => 'Nitrogen fertilizer for crop growth'],
            ['name' => '[EDIT: DAP / Fertilizer]',         'desc' => 'Phosphatic fertilizer for root development'],
            ['name' => '[EDIT: NPK / Fertilizer]',         'desc' => 'Balanced nutrient compound fertilizer'],
            ['name' => '[EDIT: Micronutrient Mix]',        'desc' => 'Micronutrient mixture for soil health'],
        ],
        'pesticides' => [
            ['name' => '[EDIT: Insecticide]',              'desc' => 'Controls common crop insects'],
            ['name' => '[EDIT: Fungicide]',                'desc' => 'Prevents fungal diseases in crops'],
            ['name' => '[EDIT: Herbicide / Weedicide]',    'desc' => 'Controls weeds in the field'],
            ['name' => '[EDIT: Plant Growth Regulator]',   'desc' => 'Improves crop growth and yield'],
        ],
        'tools' => [
            ['name' => '[EDIT: Knapsack Sprayer]',         'desc' => 'Manual backpack crop sprayer'],
            ['name' => '[EDIT: Battery Sprayer]',          'desc' => 'Rechargeable battery-operated sprayer'],
            ['name' => '[EDIT: Brush Cutter]',             'desc' => 'For clearing grass and brush'],
            ['name' => '[EDIT: Farm Hand Tool Set]',       'desc' => 'Sickles, spades, and other tools'],
        ],
        'feed' => [
            ['name' => '[EDIT: Cattle Feed]',              'desc' => 'Nutritious feed for dairy cattle'],
            ['name' => '[EDIT: Poultry Feed]',             'desc' => 'Feed for poultry birds'],
            ['name' => '[EDIT: Mineral Mixture]',          'desc' => 'Mineral supplement for livestock'],
            ['name' => '[EDIT: Fodder Seeds]',             'desc' => 'Seeds for growing fodder crops'],
        ],
    ];

    public function index(Request $request)
    {
        $selectedCategory = $request->get('category', 'all');
        $whatsapp = SiteSetting::get('contact_whatsapp', '917006596673');

        // Filter items by category or show all
        $catalog = [];
        foreach (self::CATEGORIES as $key => $cat) {
            if ($selectedCategory === 'all' || $selectedCategory === $key) {
                $catalog[$key] = [
                    'label' => $cat['label'],
                    'icon'  => $cat['icon'],
                    'desc'  => $cat['desc'],
                    'items' => self::SAMPLE_ITEMS[$key] ?? [],
                ];
            }
        }

        return view('public.products', compact('catalog', 'selectedCategory', 'whatsapp'));
    }
}
