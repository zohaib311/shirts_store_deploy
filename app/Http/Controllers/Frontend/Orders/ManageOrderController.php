<?php

namespace App\Http\Controllers\Frontend\Orders;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusMail;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ManageOrderController extends Controller
{
    public function manageOrders(Request $request)
    {
        $manageOrders = Order::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim((string) $request->input('search'));

                $query->where(function ($nested) use ($search) {
                    $nested->where('order_number', 'like', '%' . $search . '%')
                        ->orWhere('full_name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('order_status', $request->input('status'));
            })
            ->when($request->filled('payment'), function ($query) use ($request) {
                $query->where('payment_status', $request->input('payment'));
            })
            ->when($request->filled('from_date'), function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->input('from_date'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.layout.pages.orders', compact('manageOrders'));
    }

    public function orderDetails(int $id)
    {
        $orderDetails = Order::query()
            ->findOrFail($id);

        return view('admin.layout.pages.manage-orders-details', compact('orderDetails'));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'order_status' => 'required|in:' . implode(',', Order::ORDER_STATUSES),
        ]);

        $order = Order::query()->findOrFail($id);
        $order->order_status = $validated['order_status'];
        $order->save();

        if (in_array($validated['order_status'], ['shipped', 'delivered', 'canceled'])) {
            Mail::to($order->email)->send(new OrderStatusMail($order));
        }

        return redirect()
            ->back()
            ->with('order_status_message', 'Order status updated successfully.');
    }
}
