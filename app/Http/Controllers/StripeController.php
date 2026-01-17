<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Stripe\Checkout\Session;
use Stripe\Coupon;
use Stripe\Stripe;

class StripeController extends Controller
{
    public function order()
    {
        return view('order');
    }

    public function checkout(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $shipping_array = [
            [
                'shipping_rate_data' => [
                    'type' => 'fixed_amount',
                    'fixed_amount' => [
                        'amount' => $request->shipping * 100,
                        'currency' => 'aud',
                    ],
                    'display_name' => 'Standard shipping',
                ],
            ],
        ];

        $lineItems[] = [
            'price_data' => [
                'currency' => 'aud',
                'product_data' => [
                    'name' => $request->product_name,
                    'images' => [asset('images/img.png')],
                ],
                'unit_amount' => $request->unit_price * 100,
            ],
            'quantity' => $request->quantity,
        ];

        $coupons = null;
        $subtotal = $request->unit_price * $request->quantity;
        $coupon_amount = 0;
        if (!is_null($request->discount) && $request->discount > 0) {
            if ($request->discount_type == 'flat') {
                $coupon_amount = $request->discount;
                $coupons = Coupon::create([
                    'name' => 'name',
                    'amount_off' => $request->discount * 100,
                    'currency' => 'aud',
                    'id' => Str::uuid(),
                ]);
            } else {
                $coupon_amount = ($request->discount / 100) * $subtotal;
                $coupons = Coupon::create([
                    'name' => 'name',
                    'percent_off' => $request->discount,
                    'id' => Str::uuid(),
                ]);
            }
        }
        $total = $subtotal + $request->shipping + $coupon_amount;
        $order = Order::create([
            'user_id' => auth()->user()->id ?? 1,
            'product_name' => $request->product_name,
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price,
            'status' => 'Pending',
            'total_amount' => $total,
            'payment_method' => "Stripe",
        ]);
        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => route('success', ['orderId' => $order->id]),
            'cancel_url' => route('fail', ['orderId' => $order->id]),
            'discounts' => [
                [
                    'coupon' => $coupons,
                ],
            ],
            'shipping_options' => $shipping_array

        ]);

        $order->update(['stripe_token' => $session->id,]);
        return redirect()->to($session->url);
    }
}
