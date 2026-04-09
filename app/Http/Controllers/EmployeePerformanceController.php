<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeePerformanceController extends Controller
{
    /**
     * Super Admin analytics page for employee task performance.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user || !$user->isSuperAdmin()) {
            abort(403, 'Only Super Admin can access employee analytics.');
        }

        $employees = User::query()
            ->whereNotIn('role_id', [2, 3])
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'email', 'role_id']);

        $employeeFilter = (string) $request->get('employee_id', 'all');

        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : now()->startOfMonth()->startOfDay();

        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : now()->endOfMonth()->endOfDay();

        if ($endDate->lt($startDate)) {
            [$startDate, $endDate] = [$endDate->copy()->startOfDay(), $startDate->copy()->endOfDay()];
        }

        $selectedEmployees = $employeeFilter === 'all'
            ? $employees
            : $employees->where('id', (int) $employeeFilter)->values();

        $employeeStats = $selectedEmployees->map(function (User $employee) use ($startDate, $endDate) {
            $tasks = Task::query()
                ->whereHas('assignees', function ($query) use ($employee) {
                    $query->where('users.id', $employee->id);
                })
                ->with([
                    'logs' => function ($query) {
                        $query->whereIn('to_status', ['completed', 'closed'])
                            ->select('id', 'task_id', 'to_status', 'created_at')
                            ->latest('created_at');
                    },
                ])
                ->get(['id', 'description', 'status', 'stage', 'end_date', 'created_at', 'updated_at']);

            $assignedTasks = $tasks->filter(function (Task $task) use ($startDate, $endDate) {
                return $task->created_at && $task->created_at->between($startDate, $endDate);
            });

            $totalAssigned = $assignedTasks->count();

            $completedInRange = 0;
            $completedBeforeTime = 0;
            $completedOverdue = 0;
            $completedNoDeadline = 0;
            $openTasks = 0;

            foreach ($assignedTasks as $task) {
                $completionAt = $this->resolveTaskCompletionTime($task);

                if (!$completionAt || !$completionAt->between($startDate, $endDate)) {
                    $openTasks++;
                    continue;
                }

                $completedInRange++;

                if (!$task->end_date) {
                    $completedNoDeadline++;
                    continue;
                }

                if ($completionAt->lte(Carbon::parse($task->end_date))) {
                    $completedBeforeTime++;
                } else {
                    $completedOverdue++;
                }
            }

            $completionRate = $totalAssigned > 0
                ? round(($completedInRange / $totalAssigned) * 100, 1)
                : 0;

            $beforeTimeRate = $completedInRange > 0
                ? round(($completedBeforeTime / $completedInRange) * 100, 1)
                : 0;

            $overdueRate = $completedInRange > 0
                ? round(($completedOverdue / $completedInRange) * 100, 1)
                : 0;

            return [
                'employee' => $employee,
                'total_assigned' => $totalAssigned,
                'completed_in_range' => $completedInRange,
                'completed_before_time' => $completedBeforeTime,
                'completed_overdue' => $completedOverdue,
                'completed_no_deadline' => $completedNoDeadline,
                'open_tasks' => $openTasks,
                'completion_rate' => $completionRate,
                'before_time_rate' => $beforeTimeRate,
                'overdue_rate' => $overdueRate,
            ];
        })->values();

        $totals = [
            'employees' => $employeeStats->count(),
            'total_assigned' => $employeeStats->sum('total_assigned'),
            'completed_in_range' => $employeeStats->sum('completed_in_range'),
            'completed_before_time' => $employeeStats->sum('completed_before_time'),
            'completed_overdue' => $employeeStats->sum('completed_overdue'),
            'completed_no_deadline' => $employeeStats->sum('completed_no_deadline'),
            'open_tasks' => $employeeStats->sum('open_tasks'),
        ];

        $totals['completion_rate'] = $totals['total_assigned'] > 0
            ? round(($totals['completed_in_range'] / $totals['total_assigned']) * 100, 1)
            : 0;

        $totals['before_time_rate'] = $totals['completed_in_range'] > 0
            ? round(($totals['completed_before_time'] / $totals['completed_in_range']) * 100, 1)
            : 0;

        $totals['overdue_rate'] = $totals['completed_in_range'] > 0
            ? round(($totals['completed_overdue'] / $totals['completed_in_range']) * 100, 1)
            : 0;

        return view('analytics.employee-performance', [
            'employees' => $employees,
            'employeeFilter' => $employeeFilter,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'employeeStats' => $employeeStats,
            'totals' => $totals,
        ]);
    }

    private function resolveTaskCompletionTime(Task $task): ?Carbon
    {
        if (!in_array($task->status, ['completed', 'closed'], true)) {
            return null;
        }

        $statusLog = $task->logs
            ->where('to_status', $task->status)
            ->sortByDesc('created_at')
            ->first();

        $fallbackLog = $task->logs
            ->sortByDesc('created_at')
            ->first();

        $completionAt = $statusLog?->created_at ?? $fallbackLog?->created_at ?? $task->updated_at;

        return $completionAt ? Carbon::parse($completionAt) : null;
    }
}
