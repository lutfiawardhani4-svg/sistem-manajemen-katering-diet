<?php

namespace App\Domain;

final class KetoDietPlan extends MealPlan
{
    public function dailyCalories(): int { return (int) round($this->calories * 0.92); }
    public function summary(): string { return "{$this->name}: menu rendah karbohidrat, sekitar {$this->dailyCalories()} kkal/hari."; }
}
