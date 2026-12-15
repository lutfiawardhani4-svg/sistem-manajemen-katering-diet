<?php

namespace App\Domain;

use App\Interfaces\NutritionCalculableInterface;

abstract class MealPlan implements NutritionCalculableInterface
{
    protected string $name;
    protected int $calories;
    protected int $days;

    public function __construct(string $name, int $calories, int $days = 7)
    {
        $this->name = $name;
        $this->calories = $calories;
        $this->days = $days;
    }

    public function __destruct()
    {
        // This domain object owns no external resources; hook is retained for the PBO lifecycle exercise.
    }

    public function getName(): string { return $this->name; }
    public function setName(string $name): void { $this->name = $name; }
    public function getDays(): int { return $this->days; }
    abstract public function dailyCalories(): int;
    abstract public function summary(): string;
}
