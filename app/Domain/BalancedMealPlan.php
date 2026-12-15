<?php

namespace App\Domain;

final class BalancedMealPlan extends MealPlan
{
    public function dailyCalories(): int { return $this->calories; }
    public function summary(): string { return "{$this->name}: menu gizi seimbang, sekitar {$this->dailyCalories()} kkal/hari."; }
}
