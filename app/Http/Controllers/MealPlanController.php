<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidMealPlanException;
use App\Models\MealPlanRecord;
use App\Services\MealPlanService;
use Illuminate\Http\Request;

class MealPlanController extends Controller
{
    public function store(Request $request, MealPlanService $service)
    {
        $data = $request->validate(['name'=>'required|string|max:120','plan_type'=>'required|in:keto,seimbang','daily_calories'=>'required|integer|min:800|max:4000','days'=>'required|integer|min:1|max:31','price'=>'required|integer|min:1000','description'=>'nullable|string|max:1000']);
        try { $service->create($data + ['user_id'=>$request->user()->id]); } catch (InvalidMealPlanException $e) { return back()->withErrors(['daily_calories'=>$e->getMessage()])->withInput(); }
        return redirect()->route('dashboard')->with('success','Paket diet berhasil ditambahkan.');
    }
    public function update(Request $request, MealPlanRecord $mealPlan)
    {
        abort_unless($request->user()->role === 'admin' || $request->user()->id === $mealPlan->user_id,403);
        $mealPlan->update($request->validate(['name'=>'required|string|max:120','plan_type'=>'required|in:keto,seimbang','daily_calories'=>'required|integer|min:800|max:4000','days'=>'required|integer|min:1|max:31','price'=>'required|integer|min:1000','description'=>'nullable|string|max:1000']));
        return back()->with('success','Paket diet diperbarui.');
    }
    public function destroy(Request $request, MealPlanRecord $mealPlan)
    {
        abort_unless($request->user()->role === 'admin' || $request->user()->id === $mealPlan->user_id,403); $mealPlan->delete(); return back()->with('success','Paket diet dihapus.');
    }
}
