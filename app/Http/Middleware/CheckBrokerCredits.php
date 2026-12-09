<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class CheckBrokerCredits {
    public function handle(Request $request, Closure $next) {
        $user = $request->user();
        if ($user->subscription_tier === 'pro' || $user->subscription_tier === 'enterprise' || $user->report_credits > 0) {
            return $next($request);
        }
        return redirect()->route('dashboard')->with('error', 'You need Report Credits or a Pro Subscription to access this.');
    }
}
