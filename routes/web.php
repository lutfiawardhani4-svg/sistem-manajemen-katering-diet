<?php

use App\Http\Controllers\AllergyProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MealPlanController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));
Route::middleware('guest')->group(function () {
    Route::get('/login',[AuthController::class,'loginForm'])->name('login');
    Route::post('/login',[AuthController::class,'login'])->name('login.submit');
    Route::get('/register',[AuthController::class,'registerForm'])->name('register');
    Route::post('/register',[AuthController::class,'register'])->name('register.submit');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout',[AuthController::class,'logout'])->name('logout');
    Route::get('/dashboard',DashboardController::class)->name('dashboard');
    Route::get('/reports',ReportController::class)->name('reports');
    Route::post('/meal-plans',[MealPlanController::class,'store'])->name('meal-plans.store');
    Route::put('/meal-plans/{mealPlan}',[MealPlanController::class,'update'])->name('meal-plans.update');
    Route::delete('/meal-plans/{mealPlan}',[MealPlanController::class,'destroy'])->name('meal-plans.destroy');
    Route::post('/allergies',[AllergyProfileController::class,'store'])->name('allergies.store');
    Route::put('/allergies/{allergyProfile}',[AllergyProfileController::class,'update'])->name('allergies.update');
    Route::delete('/allergies/{allergyProfile}',[AllergyProfileController::class,'destroy'])->name('allergies.destroy');
    Route::post('/menu-items',[MenuItemController::class,'store'])->name('menu-items.store');
    Route::put('/menu-items/{menuItem}',[MenuItemController::class,'update'])->name('menu-items.update');
    Route::delete('/menu-items/{menuItem}',[MenuItemController::class,'destroy'])->name('menu-items.destroy');
    Route::post('/deliveries',[DeliveryController::class,'store'])->name('deliveries.store');
    Route::put('/deliveries/{delivery}',[DeliveryController::class,'update'])->name('deliveries.update');
    Route::delete('/deliveries/{delivery}',[DeliveryController::class,'destroy'])->name('deliveries.destroy');
});
