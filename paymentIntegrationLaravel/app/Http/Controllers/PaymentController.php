<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Order;
use App\Models\Payment;
use App\Services\StripeService;
use App\Services\PayPalService;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    protected $stripeService;
    protected $paypalService;

    public function __construct(StripeService $stripeService, PayPalService $paypalService)
    {
        $this->stripeService = $stripeService;
        $this->paypalService = $paypalService;
    }

    public function index()
    {
        $products = Product::all();
        return view('payments.index', compact('products'));
    }

    public function checkout(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        
        $user = Auth::user() ?? \App\Models\User::first();

        $order = Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'total_amount' => $product->price,
            'status' => 'pending',
        ]);

        if ($request->gateway === 'stripe') {
            $session = $this->stripeService->createCheckoutSession($order);
            return redirect($session->url);
        }

        if ($request->gateway === 'paypal') {
            $paypalOrder = $this->paypalService->createOrder($order);
            
            // Redirect to PayPal approval URL
            foreach ($paypalOrder['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    return redirect($link['href']);
                }
            }
        }

        return back()->with('error', 'Invalid gateway or something went wrong');
    }

    public function success(Request $request, Order $order)
    {
        if ($request->has('token')) { // PayPal success
            $this->paypalService->captureOrder($request->token);
            $gateway = 'paypal';
            $transactionId = $request->token;
        } else { // Stripe success
            $gateway = 'stripe';
            $transactionId = $request->session_id;
        }

        $order->update(['status' => 'completed']);
        
        Payment::create([
            'order_id' => $order->id,
            'gateway' => $gateway,
            'transaction_id' => $transactionId,
            'amount' => $order->total_amount,
            'status' => 'completed',
        ]);

        return view('payments.success', compact('order'));
    }

    public function cancel(Order $order)
    {
        $order->update(['status' => 'failed']);
        return view('payments.cancel', compact('order'));
    }
}
