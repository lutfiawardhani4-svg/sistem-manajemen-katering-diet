<?php

namespace App\Interfaces;

interface NutritionCalculableInterface
{
    public function dailyCalories(): int;
    public function summary(): string;
}
