<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('menu_items', function (Blueprint $table) { $table->id(); $table->foreignId('meal_plan_record_id')->constrained()->cascadeOnDelete(); $table->string('name'); $table->string('category'); $table->unsignedSmallInteger('calories'); $table->unsignedSmallInteger('protein_grams')->default(0); $table->json('allergens')->nullable(); $table->unsignedTinyInteger('delivery_day')->default(1); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('menu_items'); }
};
