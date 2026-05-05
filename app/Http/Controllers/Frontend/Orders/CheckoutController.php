<?php

namespace App\Http\Controllers\Frontend\Orders;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{


    public function getCheckoutPage()
    {
        return view('pages.checkout.checkout');
    }

    public function submitCheckout(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:120',
            'country' => 'required|string|max:120',
            'postal_code' => 'nullable|string|max:20',
            'payment_method' => 'required|in:cash_on_delivery,stripe,bank_transfer,jazzcash,easypaisa',
            'notes' => 'nullable|string|max:1000',
        ]);

        return redirect()
            ->route('checkoutPage')
            ->with('checkout_status', 'Order details submitted successfully. We will connect payment processing next.');
    }
}
