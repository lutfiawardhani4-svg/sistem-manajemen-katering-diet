<?php

namespace App\Services;

use App\Domain\BalancedMealPlan;
use App\Domain\KetoDietPlan;
use App\Exceptions\InvalidMealPlanException;
use App\Models\MealPlanRecord;
use Illuminate\Support\Facades\DB;

class MealPlanService
{
    public function create(array $data): MealPlanRecord
    {
        if ($data['daily_calories'] < 800 || $data['daily_calories'] > 4000) throw new InvalidMealPlanException('Kalori harian harus antara 800 dan 4.000 kkal.');
        $domain = $data['plan_type'] === 'keto' ? new KetoDietPlan($data['name'], (int) $data['daily_calories'], (int) $data['days']) : new BalancedMealPlan($data['name'], (int) $data['daily_calories'], (int) $data['days']);
        return DB::transaction(fn () => MealPlanRecord::create(array_replace($data, ['daily_calories' => $domain->dailyCalories()])));
    }
}
