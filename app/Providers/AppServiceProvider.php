<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;
use App\Models\User;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Auto-credit leaves on 1st of every month
        $this->autoAccrueLeaves();
    }

    /**
     * Automatically accrue leaves if it's the 1st of the month
     */
    private function autoAccrueLeaves(): void
    {
        $today = now();
        $currentMonth = $today->format('Y-m');
        
        // Check if leaves have been credited this month already
        $lastAccrualMonth = Cache::get('last_leave_accrual_month');
        
        // If already credited this month, skip
        if ($lastAccrualMonth === $currentMonth) {
            return;
        }
        
        // Credit leaves for all eligible users
        $threeMonthsAgo = $today->copy()->subMonths(3)->toDateString();
        
        $users = User::where('status', 'active')
            ->where('joining_date', '<=', $threeMonthsAgo)
            ->where(function($query) use ($currentMonth) {
                $query->whereNull('last_accrued_month')
                      ->orWhere('last_accrued_month', '!=', $currentMonth);
            })
            ->get();
        
        foreach ($users as $user) {
            // Calculate months to accrue (catch up for missed months)
            $monthsToAccrue = 1;
            
            if ($user->last_accrued_month) {
                $lastAccrued = Carbon::parse($user->last_accrued_month . '-01');
                $current = Carbon::parse($currentMonth . '-01');
                $monthsToAccrue = $lastAccrued->diffInMonths($current);
                
                if ($monthsToAccrue === 0) {
                    $monthsToAccrue = 1;
                }
            }
            
            $accrualAmount = $monthsToAccrue * 1.25;
            
            // Credit leaves
            $user->increment('leave_balance', $accrualAmount);
            
            // Check if leave balance reached 25 days - if yes, reset to 0
            if ($user->leave_balance >= 25) {
                $user->update(['leave_balance' => 0]);
            }
            
            $user->update(['last_accrued_month' => $currentMonth]);
        }
        
        // Mark this month as credited
        Cache::forever('last_leave_accrual_month', $currentMonth);
    }
}
