<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('allergy_profiles', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('allergen'); $table->string('severity')->default('sedang'); $table->text('notes')->nullable(); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('allergy_profiles'); }
};
