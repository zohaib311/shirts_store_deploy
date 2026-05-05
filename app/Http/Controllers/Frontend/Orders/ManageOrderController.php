<?php

namespace App\Http\Controllers\Frontend\Orders;

use App\Http\Controllers\Controller;
use App\Models\Order;
// use Illuminate\Http\Request;

class ManageOrderController extends Controller
{
    public function manageOrders()
    {
        $manageOrders = Order::query()
            ->latest()
            ->paginate(10);

        return view('admin.layout.pages.orders', compact('manageOrders'));
    }

    public function orderDetails(int $id)
    {
        $orderDetails = Order::query()
            ->findOrFail($id);

        return view('admin.layout.pages.manage-orders-details', compact('orderDetails'));
    }
}
