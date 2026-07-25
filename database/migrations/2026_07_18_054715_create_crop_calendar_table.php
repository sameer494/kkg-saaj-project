<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crop_calendar', function (Blueprint $table) {
            $table->id();
            $table->integer('month'); // 1-12
            $table->string('crop_name');
            $table->string('activity'); // Sowing, Harvesting, Irrigation, Fertilizing, Pest Control
            $table->text('advisory')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crop_calendar');
    }
};
