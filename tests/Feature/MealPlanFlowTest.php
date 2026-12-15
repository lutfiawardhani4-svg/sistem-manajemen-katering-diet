<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MealPlanFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_create_a_meal_plan(): void
    {
        $user = User::factory()->create(['role'=>'user']);
        $this->actingAs($user)->post('/meal-plans', ['name'=>'Paket Sehat','plan_type'=>'seimbang','daily_calories'=>1800,'days'=>7,'price'=>300000])
            ->assertRedirect('/dashboard');
        $this->assertDatabaseHas('meal_plan_records',['user_id'=>$user->id,'name'=>'Paket Sehat']);
    }

    public function test_meal_plan_rejects_calorie_target_outside_business_range(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/meal-plans', ['name'=>'Ekstrem','plan_type'=>'keto','daily_calories'=>500,'days'=>7,'price'=>300000])
            ->assertSessionHasErrors('daily_calories');
    }

    public function test_dashboard_warns_when_a_menu_matches_the_customers_allergy(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $plan = $user->mealPlans()->create(['name'=>'Menu Uji','plan_type'=>'seimbang','daily_calories'=>1800,'days'=>7,'price'=>250000]);
        $user->allergyProfiles()->create(['allergen'=>'susu','severity'=>'berat']);
        $plan->menuItems()->create(['name'=>'Sup krim','category'=>'makan malam','calories'=>300,'protein_grams'=>10,'allergens'=>['susu'],'delivery_day'=>1]);

        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee('Periksa alergen pada menu')->assertSee('Sup krim');
    }

    public function test_only_admin_can_open_the_report(): void
    {
        $customer = User::factory()->create(['role'=>'user']);
        $this->actingAs($customer)->get('/reports')->assertForbidden();

        $admin = User::factory()->create(['role'=>'admin']);
        $this->actingAs($admin)->get('/reports')->assertOk()->assertSee('Laporan katering');
    }
}
