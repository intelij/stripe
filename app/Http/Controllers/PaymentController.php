<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class PaymentController extends Controller
{
    public function success($orderId)
    {
        $order = Order::findOrFail($orderId);
        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::retrieve($order->stripe_token);
        if ($session->payment_status == 'unpaid') {
            flash()->addWarning("Payment Failed. Please try again.");
            return redirect()->route('order');
        }
        $amount = $session->amount_total;
        $paymentIntent = PaymentIntent::retrieve($session->payment_intent);
        $payment_status = $paymentIntent->status;

        if ($payment_status == 'succeeded' && $order->total_amount * 100 == $amount) {
            $user = auth()->user()->id ?? 1;
            $order->update(['status' => 'Success']);

            dump("Payment Successful. Thank you for your order!");

            flash()->addSuccess("Payment Successful. Thank you for your order!");
            return redirect()->route('order');
        } else {
            dump("Payment Failed. Please try again.");

            flash()->addWarning("Payment Failed. Please try again.");
            return redirect()->route('order');
        }


    }

    public function fail($orderId)
    {
        $order = Order::findOrFail($orderId);
        if ($order->payment == 'Pending' && \auth()->user()->id == $order->user_id) {
            $order->update(['status' => 'Failed']);

        }

        dump("XXX - Payment Failed. Please try again.");

        flash()->addWarning("Payment Failed. Please try again.");
        return redirect()->route('ecommerce');

    }
}
