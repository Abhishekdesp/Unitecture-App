<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

// Trigger leave accrual from other PC
Route::post('/trigger-leave-accrual', function (Request $request) {
    $token = $request->header('Authorization');
    $secretToken = env('SCHEDULER_SECRET_TOKEN', 'your-secret-token-here');
    
    // Check token
    if ($token !== "Bearer {$secretToken}") {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
    
    try {
        Artisan::call('leaves:accrue');
        $output = Artisan::output();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Leave accrual triggered',
            'output' => $output
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
});
