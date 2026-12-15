<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\MealPlanRecord;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate(['meal_plan_record_id'=>'required|exists:meal_plan_records,id','name'=>'required|string|max:120','category'=>'required|in:sarapan,makan siang,makan malam,camilan','calories'=>'required|integer|min:0|max:2000','protein_grams'=>'required|integer|min:0|max:200','allergens'=>'nullable|string|max:255','delivery_day'=>'required|integer|min:1|max:31']);
        $plan = MealPlanRecord::findOrFail($data['meal_plan_record_id']); abort_unless($request->user()->role==='admin'||$plan->user_id===$request->user()->id,403);
        $data['allergens'] = $data['allergens'] ? array_map('trim',explode(',',$data['allergens'])) : [];
        MenuItem::create($data); return back()->with('success','Menu berhasil ditambahkan.');
    }
    public function update(Request $request, MenuItem $menuItem)
    {
        abort_unless($request->user()->role==='admin'||$menuItem->mealPlan->user_id===$request->user()->id,403);
        $data=$request->validate(['name'=>'required|string|max:120','category'=>'required|in:sarapan,makan siang,makan malam,camilan','calories'=>'required|integer|min:0|max:2000','protein_grams'=>'required|integer|min:0|max:200','allergens'=>'nullable|string|max:255','delivery_day'=>'required|integer|min:1|max:31']);$data['allergens']=$data['allergens']?array_map('trim',explode(',',$data['allergens'])):[];$menuItem->update($data);return back()->with('success','Menu diperbarui.');
    }
    public function destroy(Request $request, MenuItem $menuItem)
    {
        abort_unless($request->user()->role==='admin'||$menuItem->mealPlan->user_id===$request->user()->id,403);$menuItem->delete();return back()->with('success','Menu dihapus.');
    }
}
