<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    protected $fillable = ['user_id','meal_plan_record_id','delivery_date','address','status','notes'];
    protected $casts = ['delivery_date' => 'date'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function mealPlan(): BelongsTo { return $this->belongsTo(MealPlanRecord::class, 'meal_plan_record_id'); }
}
