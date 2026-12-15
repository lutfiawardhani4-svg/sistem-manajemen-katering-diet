<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('meal_plan_records', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('name'); $table->string('plan_type'); $table->unsignedInteger('daily_calories'); $table->unsignedTinyInteger('days')->default(7); $table->unsignedInteger('price'); $table->text('description')->nullable(); $table->boolean('active')->default(true); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('meal_plan_records'); }
};
