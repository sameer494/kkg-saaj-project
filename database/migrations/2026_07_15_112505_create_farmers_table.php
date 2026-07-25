<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 15);
            $table->string('village')->nullable();
            $table->string('district')->nullable();
            $table->string('crop_type')->nullable();
            $table->string('interested_services')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('pending'); // pending, contacted, registered
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmers');
    }
};
