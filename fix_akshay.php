<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Carbon\Carbon;

// Fix Akshay Deokar (ID 16)
$user = User::find(16);

if ($user) {
    $joiningDate = Carbon::parse($user->joining_date);
    $today = now();
    
    // Calculate correct balance
    $completedMonths = 0;
    $currentDate = $joiningDate->copy();
    
    while ($currentDate->addMonth()->startOfMonth()->lte($today->startOfMonth())) {
        $completedMonths++;
    }
    
    $monthsForCalculation = $completedMonths;
    if ($today->day >= 1) {
        $monthsForCalculation = $completedMonths + 1;
    }
    
    $accrualMonths = max(0, $monthsForCalculation - 3);
    $correctBalance = $accrualMonths * 1.25;
    
    echo "Fixing Akshay Deokar:\n";
    echo "  Joining: {$user->joining_date->format('Y-m-d')}\n";
    echo "  Completed months: {$completedMonths}\n";
    echo "  Accrual months: {$accrualMonths}\n";
    echo "  Old balance: {$user->leave_balance}\n";
    echo "  New balance: {$correctBalance}\n";
    
    $user->update([
        'leave_balance' => $correctBalance,
        'last_accrued_month' => $today->format('Y-m')
    ]);
    
    echo "✅ FIXED!\n";
} else {
    echo "User not found\n";
}
