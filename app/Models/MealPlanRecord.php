<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MealPlanRecord extends Model
{
    protected $fillable = ['user_id','name','plan_type','daily_calories','days','price','description','active'];
    protected $casts = ['active' => 'boolean'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function menuItems(): HasMany { return $this->hasMany(MenuItem::class); }
    public function deliveries(): HasMany { return $this->hasMany(Delivery::class); }
}
