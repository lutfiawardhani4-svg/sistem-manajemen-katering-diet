<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\MealPlanRecord;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function __invoke()
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $year = (int) request('year', now()->year);
        $months = Invoice::whereYear('created_at', $year)->get()
            ->groupBy(fn ($invoice) => $invoice->created_at->format('m'))
            ->map(fn ($items, $month) => (object) [
                'month' => $month,
                'paid' => $items->where('status', 'lunas')->sum('amount'),
                'unpaid' => $items->where('status', '!=', 'lunas')->sum('amount'),
                'count' => $items->count(),
            ])->values();
        $plans = MealPlanRecord::query()->select('plan_type', DB::raw('COUNT(*) as total_plans'), DB::raw('SUM(price) as listed_value'))
            ->groupBy('plan_type')->orderBy('plan_type')->get();
        $summary = [
            'paid' => Invoice::where('status', 'lunas')->whereYear('created_at', $year)->sum('amount'),
            'unpaid' => Invoice::where('status', '!=', 'lunas')->whereYear('created_at', $year)->sum('amount'),
            'invoices' => Invoice::whereYear('created_at', $year)->count(),
            'plans' => MealPlanRecord::count(),
        ];
        return view('reports', compact('year', 'months', 'plans', 'summary'));
    }
}
