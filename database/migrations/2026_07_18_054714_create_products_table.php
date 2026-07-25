<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // seeds, fertilizers, pesticides, machinery, tools
            $table->text('description')->nullable();
            $table->string('unit')->default('per kg'); // per kg, per litre, per bag, per piece
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('subsidy_price', 10, 2)->nullable();
            $table->boolean('in_stock')->default(true);
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
