<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class HolidayController extends Controller
{
    public function index()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $holidays = Holiday::orderBy('date', 'desc')->get();
        return view('settings.holidays', compact('holidays'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date|unique:holidays,date',
        ]);

        $holiday = Holiday::create($request->only('name', 'date', 'description'));

        $holidayDate = Carbon::parse($holiday->date)->toDateString();

        // Remove stale absent records for this date so UI/statistics fallback to Holiday.
        $correctedAbsentCount = Attendance::whereDate('date', $holidayDate)
            ->where('status', 'absent')
            ->delete();

        // Reprocess this date to keep all attendance values consistent after late holiday entry.
        try {
            Artisan::call('attendance:process', ['date' => $holidayDate]);
        } catch (\Throwable $e) {
            Log::warning('Holiday attendance backfill failed', [
                'date' => $holidayDate,
                'error' => $e->getMessage(),
            ]);
        }

        $message = 'Holiday added successfully.';
        if ($correctedAbsentCount > 0) {
            $message .= " Corrected {$correctedAbsentCount} absent record(s) for this holiday date.";
        }

        return back()->with('success', $message);
    }

    public function destroy(Holiday $holiday)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $holiday->delete();
        return back()->with('success', 'Holiday removed.');
    }
}
