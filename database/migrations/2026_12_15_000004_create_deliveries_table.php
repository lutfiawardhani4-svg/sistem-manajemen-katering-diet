<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('deliveries', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->foreignId('meal_plan_record_id')->constrained()->cascadeOnDelete(); $table->date('delivery_date'); $table->string('address'); $table->string('status')->default('dijadwalkan'); $table->text('notes')->nullable(); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('deliveries'); }
};
