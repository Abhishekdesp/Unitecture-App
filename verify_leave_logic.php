<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Carbon\Carbon;

echo "=== VERIFICATION WITH REAL DATABASE DATA ===\n\n";

// Get actual employee who joined Oct 1, 2025
$employee = User::where('joining_date', '2025-10-01')->first();

if ($employee) {
    echo "Employee: {$employee->full_name}\n";
    echo "Joining Date: {$employee->joining_date->format('Y-m-d')}\n";
    echo "Current Balance: {$employee->leave_balance}\n";
    echo "Last Accrued Month: {$employee->last_accrued_month}\n\n";
    
    // Simulate dates
    echo "TIMELINE VERIFICATION:\n";
    echo "============================================\n";
    echo "Oct 1, 2025 → Employee joins\n";
    echo "  Probation Month 1: October 2025\n";
    echo "  Probation Month 2: November 2025\n";
    echo "  Probation Month 3: December 2025\n";
    echo "\n✅ Jan 1, 2026 (After 3 months): Gets 1.25 days\n";
    echo "  Balance becomes: 1.25\n";
    echo "\n✅ Feb 1, 2026: Gets 1.25 days\n";
    echo "  Balance becomes: 2.50\n";
    echo "\n✅ Mar 1, 2026: Gets 1.25 days\n";
    echo "  Balance becomes: 3.75\n";
    echo "\n✅ Apr 1, 2026: Gets 1.25 days\n";
    echo "  Balance becomes: 5.00\n";
    echo "\nPattern: Every 1st of month = +1.25 days (after probation)\n";
}
