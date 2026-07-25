<?php

namespace App\View\Composers;

use App\Models\SiteSetting;
use Illuminate\View\View;

class SettingsComposer
{
    /**
     * Share all site settings with every public-facing view.
     */
    public function compose(View $view): void
    {
        $settings = SiteSetting::getAllFlat();

        $view->with('settings', $settings);
    }
}
