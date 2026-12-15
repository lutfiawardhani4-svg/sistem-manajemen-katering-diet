<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    protected $fillable = ['meal_plan_record_id','name','category','calories','protein_grams','allergens','delivery_day'];
    protected $casts = ['allergens' => 'array'];
    public function mealPlan(): BelongsTo { return $this->belongsTo(MealPlanRecord::class, 'meal_plan_record_id'); }
}
