<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = ['user_id','meal_plan_record_id','amount','due_date','paid_at','status'];
    protected $casts = ['due_date' => 'date','paid_at' => 'datetime'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function mealPlan(): BelongsTo { return $this->belongsTo(MealPlanRecord::class, 'meal_plan_record_id'); }
}
