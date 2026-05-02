<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\Frontend\Products\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();

        $totalOrders = Order::count();
        $todayOrders = Order::whereDate('created_at', $today)->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $paidRevenueTry = Order::where('payment_status', 'paid')
            ->where('currency', 'TRY')
            ->sum('grand_total');
        $totalProducts = Product::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $newCustomersToday = User::where('role', 'customer')
            ->whereDate('created_at', $today)
            ->count();

        $recentOrders = Order::with('user')
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalOrders',
            'todayOrders',
            'pendingOrders',
            'paidRevenueTry',
            'totalProducts',
            'totalCustomers',
            'newCustomersToday',
            'recentOrders',
        ));
    }
}
