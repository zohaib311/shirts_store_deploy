<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\auth\User;
use App\Models\Shirt;

class AdminDashboardController extends Controller
{
    public function manageDashStats()
    {
        $manageDashStatsOrders = Order::all();
        $manageDashStatsUsers = User::all();
        $manageDashStatsProducts = Shirt::all();
        // return ($manageDashStats);
        return view('admin.layout.pages.dashboard', compact('manageDashStatsOrders', 'manageDashStatsUsers', 'manageDashStatsProducts'));
    }


    // public function manageDashStatsUser()
    // {
    //

    //     // return ($manageDashStats);
    //     return view('admin.layout.pages.dashboard', compact('manageDashStats'));
    // }
}
