<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalRevenue = Payment::where('status', 'paid')->sum('amount');
        $totalPayments = Payment::count();

        return view('dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'totalPayments'
        ));
    }
}