<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AutoAccrueLeaves
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            
            // Early return if joining_date is null
            if (!$user->joining_date) {
                return $next($request);
            }
            
            $today = now();
            $currentMonth = $today->format('Y-m');
            $threeMonthsAgo = $today->copy()->subMonths(3)->toDateString();

            // Logic: Active user, joined > 3 months ago, not yet accrued this month
            // Only update if all conditions are met
            if ($user->status === 'active' && 
                $user->joining_date->toDateString() <= $threeMonthsAgo && 
                $user->last_accrued_month !== $currentMonth) {
                
                // Use updateQuietly to avoid triggering model events
                $user->updateQuietly([
                    'leave_balance' => $user->leave_balance + 1.25,
                    'last_accrued_month' => $currentMonth
                ]);
            }
        }

        return $next($request);
    }
}
