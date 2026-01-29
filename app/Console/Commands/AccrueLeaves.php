<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class AccrueLeaves extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leaves:accrue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Accrue 1.25 days of leave for all active users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('--- Starting Leave Accrual Process ---');
        
        $today = now();
        $threeMonthsAgo = $today->copy()->subMonths(3)->toDateString();
        $currentMonth = $today->format('Y-m');
        
        $this->comment("Checking users who joined on or before: {$threeMonthsAgo}");
        $this->comment("Current Accrual Month: {$currentMonth}");

        $users = User::where('status', 'active')
            ->where('joining_date', '<=', $threeMonthsAgo)
            ->where(function($query) use ($currentMonth) {
                $query->whereNull('last_accrued_month')
                      ->orWhere('last_accrued_month', '!=', $currentMonth);
            })
            ->get();
        
        if ($users->isEmpty()) {
            $this->warn('No eligible users found for accrual this month (or all already accrued).');
            return;
        }

        $count = 0;
        foreach ($users as $user) {
            $oldBalance = $user->leave_balance;
            
            // Calculate how many months to accrue (in case we missed months)
            $monthsToAccrue = 1; // Default to 1 month
            
            if ($user->last_accrued_month) {
                // Calculate the difference in months between last accrual and now
                $lastAccrued = \Carbon\Carbon::parse($user->last_accrued_month . '-01');
                $current = \Carbon\Carbon::parse($currentMonth . '-01');
                $monthsToAccrue = $lastAccrued->diffInMonths($current);
                
                if ($monthsToAccrue === 0) {
                    $monthsToAccrue = 1; // Ensure at least 1 month is credited
                }
            }
            
            // Calculate total accrual
            $accrualAmount = $monthsToAccrue * 1.25;
            
            // Increment balance and update last accrued month
            $user->increment('leave_balance', $accrualAmount);
            $user->update(['last_accrued_month' => $currentMonth]);
            
            $newBalance = $user->leave_balance;
            
            $this->line("✅ Accrued {$accrualAmount} days ({$monthsToAccrue} months) for: <info>{$user->name}</info>");
            $this->line("   [Joined: {$user->joining_date->format('Y-m-d')} | Balance: {$oldBalance} -> {$newBalance}]");
            $count++;
        }

        $this->info("--- Successfully accrued leaves for {$count} users ---");
        Log::info("Leaves accrued for {$count} users for month {$currentMonth}.");
    }
}
