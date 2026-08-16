<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'orders_total' => Order::count(),
            'orders_new' => Order::where('status', 'new')->count(),
            'orders_progress' => Order::where('status', 'in_progress')->count(),
            'orders_done' => Order::where('status', 'done')->count(),
            'users_total' => User::count(),
        ];

        $recentOrders = Order::latest()->take(8)->get();

        return view('dashboard', compact('stats', 'recentOrders'));
    }
}
