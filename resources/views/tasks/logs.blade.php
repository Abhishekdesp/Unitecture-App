@extends('layouts.app')

@section('content')
    <div class="flex h-screen bg-[#F8F9FB] overflow-hidden" x-data="{ sidebarOpen: window.innerWidth >= 769 }">
        <x-sidebar role="{{ auth()->user()->role->name }}" />

        <div class="flex-1 flex flex-col h-full overflow-hidden">
            <!-- Header -->
            <header class="bg-white border-b border-slate-100 py-6 px-8 shrink-0 z-10">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('tasks.index') }}"
                            class="p-2 rounded-full hover:bg-slate-50 text-slate-400 hover:text-indigo-600 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900">Task Performance Logs</h1>
                            <p class="text-slate-500 text-sm font-medium">In-depth tracking and metrics for task
                                #{{ $task->id }}</p>
                        </div>
                    </div>
                    <div class="bg-indigo-50 px-4 py-2 rounded-lg border border-indigo-100">
                        <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Project</span>
                        <p class="text-sm font-bold text-slate-900">{{ $task->project->name }}
                            ({{ $task->project->project_code }})</p>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-8 space-y-8">
                <!-- Task Overview Card -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="flex-1">
                            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Description</h3>
                            <p class="text-lg font-semibold text-slate-800 leading-relaxed">{{ $task->description }}</p>
                        </div>
                        <div class="flex gap-4 shrink-0">
                            <div class="text-center px-4 py-2 bg-slate-50 rounded-xl border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase">Status</p>
                                <p class="text-sm font-bold text-slate-900">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}</p>
                            </div>
                            <div class="text-center px-4 py-2 bg-slate-50 rounded-xl border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase">Priority</p>
                                <p class="text-sm font-bold text-slate-900">{{ ucfirst($task->priority) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Performance Metrics Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
                    @foreach($metrics as $key => $metric)
                        <div
                            class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-all group">
                            <div class="flex items-center justify-between mb-4">
                                <div class="p-2 bg-indigo-50 rounded-lg group-hover:bg-indigo-600 transition-colors">
                                    <svg class="w-5 h-5 text-indigo-600 group-hover:text-white" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        @if($key === 'review_time')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        @elseif($key === 'supervisor_response_time')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        @elseif($key === 'employee_completion_time')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        @elseif($key === 'employee_response_time')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                            </path>
                                        @endif
                                    </svg>
                                </div>
                            </div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">{{ $metric['label'] }}</p>
                            <p class="text-2xl font-black text-slate-900">{{ $metric['value'] }}</p>
                            <p class="mt-4 text-[10px] text-slate-400 font-medium leading-tight">{{ $metric['description'] }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <!-- Detailed Logs Table -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-800">History & Transitions</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50/50">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">Timestamp</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">Actor</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">Action</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">From Status</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">To Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($logs as $log)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <p class="text-sm font-semibold text-slate-700">
                                                {{ $log->created_at->format('d M, Y') }}</p>
                                            <p class="text-[10px] text-slate-400 font-bold uppercase">
                                                {{ $log->created_at->format('h:i A') }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center text-xs font-bold text-indigo-600">
                                                    {{ substr($log->user->name ?? 'S', 0, 1) }}
                                                </div>
                                                <span
                                                    class="text-sm font-bold text-slate-900">{{ $log->user->name ?? 'System' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2.5 py-1 rounded-md text-[10px] font-black uppercase tracking-tight {{ $log->action === 'created' ? 'bg-emerald-50 text-emerald-600' : 'bg-blue-50 text-blue-600' }}">
                                                {{ str_replace('_', ' ', $log->action) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($log->from_status)
                                                <span
                                                    class="text-sm font-medium text-slate-600">{{ ucfirst(str_replace('_', ' ', $log->from_status)) }}</span>
                                            @else
                                                <span class="text-xs italic text-slate-300">N/A</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="text-sm font-bold text-slate-900">{{ ucfirst(str_replace('_', ' ', $log->to_status)) }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Documentation Section -->
                <div class="bg-indigo-900 rounded-3xl p-10 text-white relative overflow-hidden">
                    <div class="relative z-10 flex flex-col lg:flex-row gap-12">
                        <div class="flex-1">
                            <h2 class="text-3xl font-black mb-6">Metrics Documentation</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div>
                                    <h4 class="text-indigo-300 text-xs font-black uppercase tracking-widest mb-3">Supervisor
                                        Metrics</h4>
                                    <div class="space-y-6">
                                        <div>
                                            <p class="font-bold text-lg mb-1">Review Time</p>
                                            <p class="text-indigo-100/70 text-sm leading-relaxed">Calculates the total time
                                                a task spends in the "Under Review" state. This includes multiple review
                                                cycles if the task is sent back for correction.</p>
                                        </div>
                                        <div>
                                            <p class="font-bold text-lg mb-1">Response Time (Supervisor)</p>
                                            <p class="text-indigo-100/70 text-sm leading-relaxed">Measures the gap between
                                                an employee marking a task as "Completed" and the supervisor moving it to
                                                "Under Review", "Revision", or "Closed".</p>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="text-indigo-300 text-xs font-black uppercase tracking-widest mb-3">Employee
                                        Metrics</h4>
                                    <div class="space-y-6">
                                        <div>
                                            <p class="font-bold text-lg mb-1">Completion Time</p>
                                            <p class="text-indigo-100/70 text-sm leading-relaxed">Net time taken from the
                                                first moment the task was moved to "WIP" until it reached "Completed" status
                                                for the last time.</p>
                                        </div>
                                        <div>
                                            <p class="font-bold text-lg mb-1">Response Time (Employee)</p>
                                            <p class="text-indigo-100/70 text-sm leading-relaxed">Measures how long it took
                                                for the employee to start working on the task (Move to WIP) after it was
                                                created and assigned.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Abstract background shapes -->
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-32 -mt-32"></div>
                    <div class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-500/10 rounded-full -ml-48 -mb-48"></div>
                </div>
            </main>
        </div>
    </div>
@endsection