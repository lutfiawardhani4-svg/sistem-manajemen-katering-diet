<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\MealPlanRecord;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function store(Request $request)
    {
        $data=$request->validate(['meal_plan_record_id'=>'required|exists:meal_plan_records,id','delivery_date'=>'required|date|after_or_equal:today','address'=>'required|string|max:500','notes'=>'nullable|string|max:500']);$plan=MealPlanRecord::findOrFail($data['meal_plan_record_id']);abort_unless($request->user()->role==='admin'||$plan->user_id===$request->user()->id,403);$data['user_id']=$request->user()->id;Delivery::create($data);return back()->with('success','Jadwal pengiriman dicatat.');
    }
    public function update(Request $request, Delivery $delivery)
    {
        abort_unless($request->user()->role==='admin'||$delivery->user_id===$request->user()->id,403);$rules=['delivery_date'=>'required|date|after_or_equal:today','address'=>'required|string|max:500'];if($request->user()->role==='admin')$rules['status']='required|in:dijadwalkan,disiapkan,dikirim,selesai';$delivery->update($request->validate($rules));return back()->with('success','Jadwal pengiriman diperbarui.');
    }
    public function destroy(Request $request, Delivery $delivery)
    {
        abort_unless($request->user()->role==='admin'||$delivery->user_id===$request->user()->id,403);$delivery->delete();return back()->with('success','Jadwal dihapus.');
    }
}
