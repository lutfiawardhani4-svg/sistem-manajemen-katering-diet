<?php

namespace App\Http\Controllers;

use App\Models\AllergyProfile;
use App\Models\Delivery;
use App\Models\MealPlanRecord;
use App\Models\MenuItem;
use App\Traits\FormatsRupiah;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    use FormatsRupiah;

    public function __invoke()
    {
        $user = auth()->user();
        $plans = MealPlanRecord::with('menuItems')->when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))->when(request('q'), fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))->when(request('type'), fn ($q, $type) => $q->where('plan_type', $type))->latest()->paginate(10);
        $stats = ['plans' => MealPlanRecord::when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))->count(), 'deliveries' => Delivery::when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))->where('status', 'dijadwalkan')->count(), 'allergies' => AllergyProfile::when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))->count(), 'revenue' => DB::table('invoices')->where('status', 'lunas')->sum('amount')];
        $deliveries = Delivery::with('mealPlan')->when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))->latest('delivery_date')->take(10)->get();
        $allergies = AllergyProfile::when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))->latest()->get();
        $menuItems = MenuItem::with('mealPlan.user.allergyProfiles')->whereHas('mealPlan', fn ($q) => $q->when($user->role !== 'admin', fn ($owned) => $owned->where('user_id', $user->id)))->latest()->get();
        $allergenAlerts = $menuItems->filter(fn ($item) => collect($item->allergens ?? [])->contains(fn ($ingredient) => ($item->mealPlan?->user?->allergyProfiles ?? collect())->contains(fn ($allergy) => mb_strtolower(trim($allergy->allergen)) === mb_strtolower(trim($ingredient)))))->values();
        return view('dashboard', compact('plans', 'stats', 'deliveries', 'allergies', 'menuItems', 'allergenAlerts'));
    }
}
