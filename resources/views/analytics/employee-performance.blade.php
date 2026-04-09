@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-[#F8F9FB] overflow-hidden" x-data="{ sidebarOpen: window.innerWidth >= 769, mobileMenuOpen: false }">
    <x-sidebar :role="'superadmin'" />

    <main class="flex-1 flex flex-col h-full overflow-hidden relative z-0">
        <div class="md:hidden bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between sticky top-0 z-30">
            <button @click="mobileMenuOpen = true" class="p-2 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            <h1 class="text-base font-bold text-slate-800">Employee Analytics</h1>
            <div class="w-10"></div>
        </div>

        <div class="hidden md:block px-8 py-6 bg-white shrink-0 border-b border-slate-100">
            <h1 class="text-3xl font-bold text-slate-800">Employee Performance Analytics</h1>
            <p class="text-slate-500 text-base mt-1">Track before-time vs overdue task completion for team performance review.</p>
        </div>

        <div class="flex-1 overflow-y-auto p-8">
            <div class="max-w-7xl mx-auto space-y-6">
                <div class="bg-white rounded-2xl p-6 shadow-sm">
                    <form method="GET" action="{{ route('analytics.employee-performance') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                        <div class="w-full">
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Employee</label>
                            <select name="employee_id" class="w-full h-12 rounded-xl border border-transparent bg-slate-100 focus:ring-2 focus:ring-blue-500 focus:bg-white text-base px-4">
                                <option value="all" {{ $employeeFilter === 'all' ? 'selected' : '' }}>All Employees</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ (string) $employee->id === $employeeFilter ? 'selected' : '' }}>
                                        {{ $employee->full_name }}{{ (int) $employee->role_id === 1 ? ' (Supervisor)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="w-full">
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">From Date</label>
                            <input type="date" name="start_date" value="{{ $startDate->toDateString() }}" class="w-full h-12 rounded-xl border border-transparent bg-slate-100 focus:ring-2 focus:ring-blue-500 focus:bg-white text-base px-4" onchange="this.form.submit()" />
                        </div>

                        <div class="w-full">
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">To Date</label>
                            <input type="date" name="end_date" value="{{ $endDate->toDateString() }}" class="w-full h-12 rounded-xl border border-transparent bg-slate-100 focus:ring-2 focus:ring-blue-500 focus:bg-white text-base px-4" />
                        </div>

                        <div class="w-full">
                            <button type="submit" class="inline-flex items-center justify-center w-full h-12 px-5 rounded-xl shadow-sm text-base font-semibold text-white bg-blue-600 hover:bg-blue-700">
                                Apply Filters
                            </button>
                        </div>
                    </form>
                </div>

                <div class="overflow-x-auto pb-2">
                    <div class="flex gap-4 min-w-max">
                    <div class="bg-white rounded-2xl p-4 shadow-sm min-w-[190px]">
                        <div class="text-xs font-semibold text-indigo-600 uppercase">Employees</div>
                        <div class="text-2xl font-bold text-indigo-900 mt-2">{{ $totals['employees'] }}</div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 shadow-sm min-w-[190px]">
                        <div class="text-xs font-semibold text-slate-600 uppercase">Assigned Tasks</div>
                        <div class="text-2xl font-bold text-slate-900 mt-2">{{ $totals['total_assigned'] }}</div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 shadow-sm min-w-[190px]">
                        <div class="text-xs font-semibold text-blue-600 uppercase">Completed</div>
                        <div class="text-2xl font-bold text-blue-900 mt-2">{{ $totals['completed_in_range'] }}</div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 shadow-sm min-w-[190px]">
                        <div class="text-xs font-semibold text-emerald-600 uppercase">Before Time</div>
                        <div class="text-2xl font-bold text-emerald-900 mt-2">{{ $totals['completed_before_time'] }}</div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 shadow-sm min-w-[190px]">
                        <div class="text-xs font-semibold text-rose-600 uppercase">Overdue</div>
                        <div class="text-2xl font-bold text-rose-900 mt-2">{{ $totals['completed_overdue'] }}</div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 shadow-sm min-w-[190px]">
                        <div class="text-xs font-semibold text-amber-600 uppercase">Open Tasks</div>
                        <div class="text-2xl font-bold text-amber-900 mt-2">{{ $totals['open_tasks'] }}</div>
                    </div>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                    <h2 class="text-lg font-bold text-slate-800">Analytics Overview</h2>
                    <span class="text-sm text-slate-500">Range: {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</span>
                </div>

                    @php
                        $beforePct = $totals['completed_in_range'] > 0 ? round(($totals['completed_before_time'] / $totals['completed_in_range']) * 100, 1) : 0;
                        $overduePct = $totals['completed_in_range'] > 0 ? round(($totals['completed_overdue'] / $totals['completed_in_range']) * 100, 1) : 0;
                        $noDeadlinePct = max(0, 100 - $beforePct - $overduePct);
                    @endphp

                <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                    <div class="rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 p-5 shadow-sm">
                            <p class="text-xs uppercase tracking-wide font-semibold text-blue-700">Execution Health</p>
                            <div class="mt-2 flex items-end justify-between">
                                <h3 class="text-3xl font-bold text-slate-900">{{ $totals['completion_rate'] }}%</h3>
                                <span class="text-xs font-medium text-slate-600">Completion Rate</span>
                            </div>
                            <div class="mt-4 w-full h-3 rounded-full bg-white/80 overflow-hidden">
                                <div class="h-full bg-blue-500" style="width: {{ $totals['completion_rate'] }}%"></div>
                            </div>
                            <div class="mt-3 grid grid-cols-3 gap-2 text-center text-xs">
                                <div class="rounded-lg bg-white/90 px-2 py-2">
                                    <p class="text-slate-500">Assigned</p>
                                    <p class="font-bold text-slate-900">{{ $totals['total_assigned'] }}</p>
                                </div>
                                <div class="rounded-lg bg-white/90 px-2 py-2">
                                    <p class="text-slate-500">Completed</p>
                                    <p class="font-bold text-blue-700">{{ $totals['completed_in_range'] }}</p>
                                </div>
                                <div class="rounded-lg bg-white/90 px-2 py-2">
                                    <p class="text-slate-500">Open</p>
                                    <p class="font-bold text-amber-700">{{ $totals['open_tasks'] }}</p>
                                </div>
                            </div>
                    </div>

                    <div class="rounded-2xl bg-gradient-to-br from-emerald-50 to-amber-50 p-5 shadow-sm">
                        <p class="text-xs uppercase tracking-wide font-semibold text-emerald-700">Completion Quality</p>
                        <div class="mt-2 flex items-end justify-between">
                            <h3 class="text-3xl font-bold text-slate-900">{{ $beforePct }}%</h3>
                            <span class="text-xs font-medium text-slate-600">On-Time Share</span>
                        </div>
                        <div class="mt-4 w-full h-3 rounded-full bg-white/80 overflow-hidden flex">
                            <div class="h-full bg-emerald-500" style="width: {{ $beforePct }}%"></div>
                            <div class="h-full bg-rose-500" style="width: {{ $overduePct }}%"></div>
                            <div class="h-full bg-amber-400" style="width: {{ $noDeadlinePct }}%"></div>
                        </div>
                        <div class="mt-3 grid grid-cols-3 gap-2 text-center text-xs">
                            <div class="rounded-lg bg-white/90 px-2 py-2">
                                <p class="text-slate-500">Before Time</p>
                                <p class="font-bold text-emerald-700">{{ $totals['completed_before_time'] }}</p>
                            </div>
                            <div class="rounded-lg bg-white/90 px-2 py-2">
                                <p class="text-slate-500">Overdue</p>
                                <p class="font-bold text-rose-700">{{ $totals['completed_overdue'] }}</p>
                            </div>
                            <div class="rounded-lg bg-white/90 px-2 py-2">
                                <p class="text-slate-500">No Deadline</p>
                                <p class="font-bold text-amber-700">{{ $totals['completed_no_deadline'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 mb-5">
                        <h2 class="text-lg font-bold text-slate-800">Employee Performance Table</h2>
                        <span class="text-sm text-slate-500">Quick, clean summary by employee</span>
                    </div>

                    <div class="overflow-x-auto rounded-2xl shadow-sm bg-white">
                        <table class="min-w-full text-base">
                            <thead class="bg-slate-50 text-slate-600 uppercase text-sm tracking-wide">
                                <tr>
                                    <th class="px-5 py-4 text-left">Employee</th>
                                    <th class="px-5 py-4 text-center">Assigned</th>
                                    <th class="px-5 py-4 text-center">Completed</th>
                                    <th class="px-5 py-4 text-center">Before</th>
                                    <th class="px-5 py-4 text-center">Overdue</th>
                                    <th class="px-5 py-4 text-center">Open</th>
                                    <th class="px-5 py-4 text-left">Completion</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse($employeeStats as $row)
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="px-5 py-4 font-semibold text-slate-800">{{ $row['employee']->full_name }}</td>
                                        <td class="px-5 py-4 text-center font-semibold text-slate-700">{{ $row['total_assigned'] }}</td>
                                        <td class="px-5 py-4 text-center font-semibold text-blue-700">{{ $row['completed_in_range'] }}</td>
                                        <td class="px-5 py-4 text-center font-semibold text-emerald-700">{{ $row['completed_before_time'] }}</td>
                                        <td class="px-5 py-4 text-center font-semibold text-rose-700">{{ $row['completed_overdue'] }}</td>
                                        <td class="px-5 py-4 text-center font-semibold text-amber-700">{{ $row['open_tasks'] }}</td>
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                                                    <div class="h-full bg-blue-500" style="width: {{ $row['completion_rate'] }}%"></div>
                                                </div>
                                                <span class="text-sm font-semibold text-blue-700 w-14 text-right">{{ $row['completion_rate'] }}%</span>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-5 py-10 text-center text-slate-500">No employee data found for selected filters.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
