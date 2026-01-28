<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

// Fix Ninad Ekke (ID: 11)
$user = User::find(11);

if ($user) {
    echo "=== Fixing Ninad Ekke ===\n";
    echo "Before:\n";
    echo "  Name: {$user->full_name}\n";
    echo "  Joining: {$user->joining_date->format('Y-m-d')}\n";
    echo "  Balance: {$user->leave_balance}\n";
    echo "  Last Accrued: {$user->last_accrued_month}\n\n";

    // Correction: Add missing February credit
    $user->update([
        'leave_balance' => 2.50,
        'last_accrued_month' => '2026-02'
    ]);

    echo "After:\n";
    echo "  Balance: {$user->leave_balance}\n";
    echo "  Last Accrued: {$user->last_accrued_month}\n";
    echo "\n✅ Fixed! Ninad now has 2.50 days (1.25 Jan + 1.25 Feb)\n";
} else {
    echo "User ID 11 not found\n";
}
