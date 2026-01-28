<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

// Fix tempuser (ID: 13) - Add missing January credit
$user = User::find(13);

if ($user) {
    echo "=== Fixing tempuser ===\n";
    echo "Before:\n";
    echo "  Name: {$user->full_name}\n";
    echo "  Joining: {$user->joining_date->format('Y-m-d')}\n";
    echo "  Balance: {$user->leave_balance}\n";
    echo "  Last Accrued: {$user->last_accrued_month}\n\n";

    // Add missing January credit (1.25)
    $user->update([
        'leave_balance' => 2.50  // 1.25 (Jan) + 1.25 (Feb)
    ]);

    echo "After:\n";
    echo "  Balance: {$user->leave_balance}\n";
    echo "\n✅ Fixed! tempuser now has 2.50 days (1.25 Jan + 1.25 Feb)\n";
} else {
    echo "User ID 13 not found\n";
}
