<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class StripeController extends Controller {
    public function buyCredits(Request $request) {
        Stripe::setApiKey(config('services.stripe.secret'));
        $user = Auth::user();
        $checkout_session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => ['currency' => 'usd', 'product_data' => ['name' => 'Aviation Intelligence: 10 Report Credits'], 'unit_amount' => 49000],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('dashboard'),
            'customer_email' => $user->email,
            'metadata' => ['user_id' => $user->id, 'credits_to_add' => 10],
        ]);
        return redirect($checkout_session->url);
    }
    public function success(Request $request) {
        Stripe::setApiKey(config('services.stripe.secret'));
        $session = Session::retrieve($request->session_id);
        $creditsToAdd = $session->metadata->credits_to_add ?? 0;
        $user = Auth::user();
        $user->increment('report_credits', $creditsToAdd);
        return redirect()->route('dashboard')->with('success', "Successfully added {$creditsToAdd} credits!");
    }
}
