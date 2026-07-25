<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('csc_services', function (Blueprint $table) {
            $table->id();
            $table->string('category');      // e-Governance, Financial, Education, Healthcare, Other
            $table->string('title');          // e.g. "Aadhaar Services"
            $table->string('icon')->default('bi-gear');
            $table->text('description');
            $table->string('items')->nullable(); // comma-separated list of sub-services
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('csc_services');
    }
};
