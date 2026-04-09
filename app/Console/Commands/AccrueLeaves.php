<?php

namespace App\Console\Commands;

use App\Models\Attendance;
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
    protected $description = 'Accrue 1.25 leave for eligible users based on previous month attendance';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('--- Starting Leave Accrual Process (Previous Month Based) ---');

        $now = now();
        $previousMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $previousMonthEnd = $now->copy()->subMonthNoOverflow()->endOfMonth();
        $targetMonth = $previousMonthStart->format('Y-m');
        $probationCutoff = $previousMonthEnd->copy()->subMonthsNoOverflow(3)->toDateString();

        $this->comment('Evaluating month: ' . $previousMonthStart->format('F Y'));
        $this->comment("3-month probation cutoff (joining_date <=): {$probationCutoff}");

        $users = User::query()
            ->where('status', 'active')
            ->whereNotNull('joining_date')
            ->where('joining_date', '<=', $probationCutoff)
            ->where(function ($query) use ($targetMonth) {
                $query->whereNull('last_accrued_month')
                    ->orWhere('last_accrued_month', '!=', $targetMonth);
            })
            ->get();

        if ($users->isEmpty()) {
            $this->warn('No eligible users found for accrual (or all already credited for target month).');
            return;
        }

        $creditedCount = 0;
        foreach ($users as $user) {
            $presentDays = Attendance::query()
                ->where('user_id', $user->id)
                ->whereBetween('date', [$previousMonthStart->toDateString(), $previousMonthEnd->toDateString()])
                ->where('status', 'present')
                ->select('date')
                ->distinct()
                ->count('date');

            if ($presentDays >= 20) {
                $oldBalance = (float) $user->leave_balance;
                $user->update([
                    'leave_balance' => $oldBalance + 1.25,
                    'last_accrued_month' => $targetMonth,
                ]);

                $this->line("✅ Accrued 1.25 for: <info>{$user->name}</info>");
                $this->line("   [Present Days: {$presentDays} | Balance: {$oldBalance} -> " . number_format((float) $user->leave_balance, 2) . "]");
                $creditedCount++;
            } else {
                $this->line("⏭️ Skipped: <comment>{$user->name}</comment> (Present Days: {$presentDays} < 20)");
            }
        }

        $this->info("--- Leave accrual completed. Credited users: {$creditedCount} ---");
        Log::info('Leave accrual completed', [
            'target_month' => $targetMonth,
            'credited_users' => $creditedCount,
        ]);
    }
}
