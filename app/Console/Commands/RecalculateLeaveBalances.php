<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Carbon\Carbon;

class RecalculateLeaveBalances extends Command
{
    protected $signature = 'leaves:recalculate {--user_id=}';
    protected $description = 'Recalculate leave balances for all users based on their joining date';

    public function handle()
    {
        $this->info('=== Recalculating Leave Balances ===');
        
        $userId = $this->option('user_id');
        
        if ($userId) {
            $users = User::where('id', $userId)->get();
        } else {
            $users = User::where('status', 'active')->get();
        }

        $today = Carbon::now();
        $currentMonth = $today->format('Y-m');
        
        foreach ($users as $user) {
            $joiningDate = Carbon::parse($user->joining_date);
            
            // Calculate COMPLETE months since joining
            // Count only months where the 1st has passed
            $completedMonths = 0;
            $currentDate = $joiningDate->copy();
            
            while ($currentDate->addMonth()->startOfMonth()->lte($today->startOfMonth())) {
                $completedMonths++;
            }
            
            // After 3 months probation, calculate accrual months
            // Example: Joined Oct 1, 2025, today is Feb 1, 2026
            // Oct → Nov (month 1), Nov → Dec (month 2), Dec → Jan (month 3), Jan → Feb (month 4)
            // Completed months = 4
            // Accrual months = 4 - 3 = 1 (only January counts, Feb is current month)
            
            // But on Feb 1st, we want to include February in the accrual
            // So let's check if we're on or after the 1st of current month
            $monthsForCalculation = $completedMonths;
            if ($today->day >= 1) {
                $monthsForCalculation = $completedMonths + 1; // Include current month
            }
            
            $accrualMonths = max(0, $monthsForCalculation - 3);
            $correctBalance = $accrualMonths * 1.25;
            $oldBalance = $user->leave_balance;
            
            // Update balance and last_accrued_month
            $user->update([
                'leave_balance' => $correctBalance,
                'last_accrued_month' => $currentMonth
            ]);
            
            $this->line("✅ {$user->name}");
            $this->line("   Joined: {$joiningDate->format('Y-m-d')} | Completed months: {$completedMonths}");
            $this->line("   Accrual months (after 3-month probation): {$accrualMonths}");
            $this->line("   Balance: {$oldBalance} → {$correctBalance}");
            $this->line("");
        }
        
        $this->info('=== Recalculation Complete ===');
    }
}
