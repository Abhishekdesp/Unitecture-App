<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use App\Models\User;

class SettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        $user = Auth::user();
        $employees = [];
        
        // Load employees based on user role
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            $employees = User::where('role_id', '!=', 2)->where('role_id', '!=', 3)
                ->orderBy('full_name')
                ->get();
        }
        
        return view('settings.index', ['employees' => $employees]);
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'new_password' => ['required', 'confirmed', Password::min(8)
                ->mixedCase()
                ->numbers()],
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('settings.index')->with('success', 'Password updated successfully!');
    }

    /**
     * Update employee leave balance.
     */
    public function updateLeaveBalance(Request $request)
    {
        $admin = Auth::user();
        
        // Only Admin and Super Admin can access
        if (!$admin->isAdmin() && !$admin->isSuperAdmin()) {
            return redirect()->route('settings.index')->with('error', 'Unauthorized access');
        }

        $request->validate([
            'employee_id' => 'required|exists:users,id',
            'new_balance' => 'required|numeric|min:0|max:25',
        ]);

        $employee = User::findOrFail($request->employee_id);
        $oldBalance = $employee->leave_balance;
        $newBalance = $request->new_balance;

        // Update balance
        $employee->update(['leave_balance' => $newBalance]);

        // Log the action
        Log::info("Leave balance updated", [
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
            'employee_id' => $employee->id,
            'employee_name' => $employee->name,
            'old_balance' => $oldBalance,
            'new_balance' => $newBalance,
        ]);

        return redirect()->route('settings.index')->with('success', 
            "Updated {$employee->name}'s leave balance from {$oldBalance} to {$newBalance}");
    }
}
