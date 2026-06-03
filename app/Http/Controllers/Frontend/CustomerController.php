<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    private const ORDER_STATUS_FILTERS = Order::ORDER_STATUSES;

    private function currentUser(): User
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(401);
        }

        return $user;
    }

    public function dashboard()
    {
        $user = $this->currentUser();
        $ordersQuery = Order::query()->where('user_id', $user->id);

        $stats = [
            'total_orders' => (clone $ordersQuery)->count(),
            'total_items' => (int) (clone $ordersQuery)->sum('items_count'),
            'pending_orders' => (clone $ordersQuery)->where('order_status', Order::STATUS_PENDING)->count(),
            'processing_orders' => (clone $ordersQuery)->where('order_status', Order::STATUS_PROCESSING)->count(),
            'shipped_orders' => (clone $ordersQuery)->where('order_status', Order::STATUS_SHIPPED)->count(),
            'delivered_orders' => (clone $ordersQuery)->where('order_status', Order::STATUS_DELIVERED)->count(),
            'canceled_orders' => (clone $ordersQuery)->where('order_status', Order::STATUS_CANCELED)->count(),
            'total_spent' => (float) (clone $ordersQuery)->sum('total_amount'),
        ];

        $recentOrders = Order::query()
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact('stats', 'recentOrders'));
    }

    public function orders()
    {
        $orders = Order::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        $currentFilter = 'all';
        $pageTitle = 'All Orders';

        return view('customer.orders', compact('orders', 'currentFilter', 'pageTitle'));
    }

    public function ordersByStatus(string $status)
    {
        $status = strtolower($status);
        if (!in_array($status, self::ORDER_STATUS_FILTERS, true)) {
            abort(404);
        }

        $orders = Order::query()
            ->where('user_id', Auth::id())
            ->where('order_status', $status)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $currentFilter = $status;
        $pageTitle = ucfirst($status) . ' Orders';

        return view('customer.orders', compact('orders', 'currentFilter', 'pageTitle'));
    }

    public function orderDetails($id)
    {
        $order = Order::query()
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('customer.order-details', compact('order'));
    }

    public function settings()
    {
        $user = $this->currentUser();
        return view('customer.settings', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = $this->currentUser();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        return redirect()->route('customer.settings')->with('customer_status', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $user = $this->currentUser();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return redirect()->route('customer.settings')->withErrors([
                'current_password' => 'Current password is incorrect.',
            ])->withInput();
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()->route('customer.settings')->with('customer_status', 'Password updated successfully.');
    }
}
