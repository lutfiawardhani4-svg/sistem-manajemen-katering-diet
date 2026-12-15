<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MealPlanRecord;
use App\Models\Invoice;
use App\Models\Delivery;
use App\Models\AllergyProfile;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(['email'=>'admin@rasasehat.test'], ['name'=>'Admin Rasa Sehat','password'=>'password','role'=>'admin']);
        $customer = User::firstOrCreate(['email'=>'pelanggan@rasasehat.test'], ['name'=>'Pelanggan Demo','password'=>'password','role'=>'user']);
        $balanced = MealPlanRecord::firstOrCreate(['user_id'=>$customer->id,'name'=>'Seimbang Aktif 7 Hari'], ['plan_type'=>'seimbang','daily_calories'=>1800,'days'=>7,'price'=>350000,'description'=>'Menu rumahan dengan karbohidrat kompleks, protein, sayur, dan buah.']);
        $keto = MealPlanRecord::firstOrCreate(['user_id'=>$customer->id,'name'=>'Keto Praktis 5 Hari'], ['plan_type'=>'keto','daily_calories'=>1600,'days'=>5,'price'=>425000,'description'=>'Paket rendah karbohidrat dengan pilihan lauk tinggi protein.']);
        $balanced->menuItems()->firstOrCreate(['name'=>'Ayam panggang dan nasi merah'], ['category'=>'makan siang','calories'=>520,'protein_grams'=>34,'allergens'=>['kedelai'],'delivery_day'=>1]);
        $balanced->menuItems()->firstOrCreate(['name'=>'Oat pisang dan yogurt'], ['category'=>'sarapan','calories'=>360,'protein_grams'=>14,'allergens'=>['susu'],'delivery_day'=>1]);
        $balanced->menuItems()->firstOrCreate(['name'=>'Udang saus bawang (contoh alergen)'], ['category'=>'makan malam','calories'=>420,'protein_grams'=>28,'allergens'=>['udang'],'delivery_day'=>3]);
        AllergyProfile::firstOrCreate(['user_id'=>$customer->id,'allergen'=>'udang'], ['severity'=>'berat','notes'=>'Hindari kontaminasi silang.']);
        Delivery::firstOrCreate(['user_id'=>$customer->id,'meal_plan_record_id'=>$balanced->id,'delivery_date'=>now()->addDay()->toDateString()], ['address'=>'Jl. Merdeka No. 10, Pringsewu','status'=>'dijadwalkan','notes'=>'Antar sebelum pukul 12.00']);
        Invoice::firstOrCreate(['user_id'=>$customer->id,'meal_plan_record_id'=>$balanced->id], ['amount'=>$balanced->price,'due_date'=>now()->addDays(7)->toDateString(),'status'=>'lunas','paid_at'=>now()]);
    }
}
