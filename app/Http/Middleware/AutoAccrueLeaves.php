<?php

namespace App\Http\Middleware;

use App\Models\Attendance;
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

            if (!$user->joining_date || $user->status !== 'active') {
                return $next($request);
            }

            // Credit is earned for the previous month only.
            $now = now();
            $previousMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
            $previousMonthEnd = $now->copy()->subMonthNoOverflow()->endOfMonth();
            $targetMonth = $previousMonthStart->format('Y-m');

            // Read latest DB value to avoid stale auth user object.
            $user = $user->fresh();
            if (!empty($user->last_accrued_month) && $user->last_accrued_month >= $targetMonth) {
                return $next($request);
            }

            // Probation rule: full 3 months must be completed by previous month end.
            $probationCutoff = $previousMonthEnd->copy()->subMonthsNoOverflow(3)->toDateString();
            if ($user->joining_date->toDateString() > $probationCutoff) {
                return $next($request);
            }

            $presentDays = Attendance::query()
                ->where('user_id', $user->id)
                ->whereBetween('date', [$previousMonthStart->toDateString(), $previousMonthEnd->toDateString()])
                ->where('status', 'present')
                ->select('date')
                ->distinct()
                ->count('date');

            if ($presentDays >= 20) {
                $user->updateQuietly([
                    'leave_balance' => (float) $user->leave_balance + 1.25,
                    'last_accrued_month' => $targetMonth,
                ]);

                $request->session()->flash(
                    'leave_credit_message',
                    'You earned 1.25 leave for ' . $previousMonthStart->format('F Y') . '. Continue to work in this month to earn more.'
                );
            }
        }

        return $next($request);
    }
}
