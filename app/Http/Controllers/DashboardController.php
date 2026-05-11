<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $todayTransactions = Transaction::whereDate('created_at', $today)->get();
        $todayRevenue      = $todayTransactions->sum('total_amount');
        $todayCount        = $todayTransactions->count();

        $totalRevenue   = Transaction::sum('total_amount');
        $totalCount     = Transaction::count();
        $categoryCount  = Category::count();
        $productCount   = Product::count();

        // Revenue chart data (last 7 days)
        $chartData = collect(range(6, 0))->map(function ($daysAgo) {
            $date = Carbon::today()->subDays($daysAgo);
            return [
                'date'    => $date->format('d M'),
                'revenue' => Transaction::whereDate('created_at', $date)->sum('total_amount'),
            ];
        });

        $recentTransactions = Transaction::with('user', 'details.product')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'todayRevenue', 'todayCount',
            'totalRevenue', 'totalCount',
            'categoryCount', 'productCount',
            'chartData', 'recentTransactions'
        ));
    }
}
