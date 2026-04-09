@extends('layouts.app')

@section('content')
    <div class="flex h-screen bg-slate-50 overflow-hidden" x-data="{ sidebarOpen: window.innerWidth >= 769, mobileMenuOpen: false, filterStatus: 'all' }">
        <x-sidebar :role="Auth::user()->isSuperAdmin() ? 'superadmin' : (Auth::user()->isAdmin() ? 'admin' : (Auth::user()->isSupervisor() ? 'supervisor' : 'employee'))" />

        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Mobile Header with Menu Button -->
            <div class="md:hidden bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between sticky top-0 z-30">
                <button @click="mobileMenuOpen = true" class="p-2 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <h1 class="text-base font-bold text-slate-800">My Leaves</h1>
                <button onclick="document.getElementById('apply-leave-modal').classList.remove('hidden')"
                    class="p-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </button>
            </div>

            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                <div class="space-y-4 sm:space-y-6">
                    <!-- Desktop Header -->
                    <div class="hidden md:flex items-center justify-between">
                        <div class="flex items-center gap-3 sm:gap-4">
                            <button onclick="history.back()"
                                class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded-full hover:bg-slate-100">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                            </button>
                            <div>
                                <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">My Leaves</h1>
                                <p class="text-slate-500 text-xs sm:text-sm mt-1">Apply for time off and track your leave requests.</p>
                            </div>
                        </div>
                        <button onclick="document.getElementById('apply-leave-modal').classList.remove('hidden')"
                            class="px-4 sm:px-6 py-2 sm:py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg flex items-center gap-2 transition-colors shadow-md btn-touch">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                                </path>
                            </svg>
                            <span class="hidden sm:inline">Apply Leave</span>
                        </button>
                    </div>

                    {{-- Stats Cards --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 items-start gap-4 mb-6 max-w-4xl">
                        {{-- Current Balance Card --}}
                        <div style="background-color: #2563EB;" class="rounded-lg p-5 shadow-md">
                            <div class="mb-4">
                                <p style="color: rgba(255,255,255,0.8);" class="text-xs font-semibold uppercase tracking-wider mb-2">Remaining</p>
                                <p style="color: #FFFFFF;" class="text-4xl font-bold">{{ number_format($earnedLeaves, 2) }}</p>
                                <p style="color: rgba(255,255,255,0.7);" class="text-sm">days</p>
                            </div>
                            <div style="border-top: 1px solid rgba(255,255,255,0.2);" class="pt-4 mb-4">
                                <p style="color: rgba(255,255,255,0.8);" class="text-xs font-semibold uppercase tracking-wider mb-2">Earned</p>
                                <p style="color: #FFFFFF;" class="text-2xl font-bold">{{ number_format($totalEarnedLeaves, 2) }}</p>
                                <p style="color: rgba(255,255,255,0.7);" class="text-sm">days</p>
                            </div>
                            <div style="border-top: 1px solid rgba(255,255,255,0.2);" class="pt-4">
                                <p style="color: rgba(255,255,255,0.8);" class="text-xs font-semibold uppercase tracking-wider mb-2">Used</p>
                                <p style="color: #FFFFFF;" class="text-2xl font-bold">{{ number_format($usedLeaves, 2) }}</p>
                                <p style="color: rgba(255,255,255,0.7);" class="text-sm">days</p>
                            </div>
                        </div>

                        {{-- Total Requests Card --}}
                        <button @click="filterStatus = 'all'"
                            class="relative self-start h-fit bg-white rounded-lg shadow border border-slate-100 overflow-hidden cursor-pointer hover:border-blue-300 hover:shadow-md transition-all"
                            :class="filterStatus === 'all' && 'border-blue-500 shadow-md'">
                            <div class="p-2.5 sm:p-3 flex items-start justify-between gap-2">
                                <div class="h-1 bg-blue-500 absolute top-0 left-0 right-0"></div>
                                <div>
                                    <p class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold mb-0.5">Total
                                        Requests</p>
                                    <p class="text-2xl sm:text-3xl font-bold text-blue-600">{{ $leaves->count() }}</p>
                                </div>
                                <div
                                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-blue-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                        </button>

                        {{-- Rejected Card --}}
                        <button @click="filterStatus = 'rejected'"
                            class="relative self-start h-fit bg-white rounded-lg shadow border border-slate-100 overflow-hidden cursor-pointer hover:border-red-300 hover:shadow-md transition-all"
                            :class="filterStatus === 'rejected' && 'border-red-500 shadow-md'">
                            <div class="p-2.5 sm:p-3 flex items-start justify-between gap-2">
                                <div class="h-1 bg-red-500 absolute top-0 left-0 right-0"></div>
                                <div>
                                    <p class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold mb-0.5">Rejected
                                    </p>
                                    <p class="text-2xl sm:text-3xl font-bold text-red-500">
                                        {{ $leaves->where('status', 'rejected')->count() }}</p>
                                </div>
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-red-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </div>
                            </div>
                        </button>

                        {{-- Approved Card --}}
                        <button @click="filterStatus = 'approved'"
                            class="relative self-start h-fit bg-white rounded-lg shadow border border-slate-100 overflow-hidden cursor-pointer hover:border-green-300 hover:shadow-md transition-all"
                            :class="filterStatus === 'approved' && 'border-green-500 shadow-md'">
                            <div class="p-2.5 sm:p-3 flex items-start justify-between gap-2">
                                <div class="h-1 bg-green-500 absolute top-0 left-0 right-0"></div>
                                <div>
                                    <p class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold mb-0.5">Approved
                                    </p>
                                    <p class="text-2xl sm:text-3xl font-bold text-green-600">
                                        {{ $leaves->whereIn('status', ['approved', 'approved_by_superadmin'])->count() }}
                                    </p>
                                </div>
                                <div
                                    class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-green-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                        </button>
                    </div>

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-md">
                            <ul class="list-disc list-inside text-sm">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                        <div id="successBanner"
                            class="bg-green-50 border border-green-200 text-green-600 px-4 py-3 rounded-md text-sm">
                            {!! session('success') !!}
                        </div>
                        <script>
                            setTimeout(() => {
                                const banner = document.getElementById('successBanner');
                                if (banner) {
                                    banner.style.display = 'none';
                                }
                            }, 2000);
                        </script>
                    @endif

                    <!-- Leaves List -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden border border-slate-200">
                        <div class="overflow-x-auto -mx-4 sm:mx-0">
                            <table class="w-full text-sm text-left min-w-[640px]">
                                <thead class="bg-slate-50 border-b border-slate-200">
                                    <tr>
                                        <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-slate-700 text-xs sm:text-sm">Leave Type / Reason</th>
                                        <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-slate-700 text-xs sm:text-sm">Dates & Duration</th>
                                        <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-slate-700 text-center text-xs sm:text-sm">Approval Progress
                                        </th>
                                        <th class="px-3 sm:px-6 py-3 sm:py-4 font-semibold text-slate-700 text-center text-xs sm:text-sm">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($leaves as $leave)
                                        <tr class="hover:bg-slate-50/50 transition-colors"
                                            x-show="filterStatus === 'all' || (filterStatus === 'pending' && ['pending', 'approved_by_supervisor'].includes('{{ $leave->status }}')) || (filterStatus === 'rejected' && '{{ $leave->status }}' === 'rejected') || (filterStatus === 'approved' && ['approved', 'approved_by_superadmin'].includes('{{ $leave->status }}'))">
                                            {{-- Leave Type / Reason --}}
                                            <td class="px-3 sm:px-6 py-4 sm:py-5">
                                                <p class="font-semibold text-slate-900 text-xs sm:text-sm" title="{{ $leave->reason }}">
                                                    {{ Str::limit($leave->reason, 35, '...') }}</p>
                                                <p class="text-xs text-slate-400 capitalize">{{ $leave->leave_type }} Leave</p>
                                                @if($leave->is_half_day)
                                                    <p class="text-[11px] text-blue-700 font-semibold mt-1">Half Day</p>
                                                @endif
                                            </td>

                                            {{-- Dates & Duration --}}
                                            <td class="px-3 sm:px-6 py-4 sm:py-5">
                                                <p class="text-slate-900 font-medium text-xs sm:text-sm">{{ $leave->start_date->format('d M') }} -
                                                    {{ $leave->end_date->format('d M') }}</p>
                                                <p class="text-xs text-slate-500">{{ $leave->days }} Days</p>
                                            </td>

                                            {{-- Approval Progress --}}
                                            <td class="px-3 sm:px-6 py-4 sm:py-5 text-center">
                                                <div class="flex items-center justify-center">
                                                    <div class="inline-flex items-center justify-center gap-2">
                                                        @php
                                                            $s = $leave->status;
                                                            $requesterRoleId = $leave->requester_role_id ?? 0;
                                                            $isEmployee = !in_array($requesterRoleId, [1, 2, 3]);
                                                            $isStaff = in_array($requesterRoleId, [1, 2, 3]);

                                                            // Employee Flow: Self -> Supervisor -> Admin
                                                            if ($isEmployee) {
                                                                $selfDone = true;
                                                                $supervisorDone = in_array($s, ['approved_by_supervisor', 'approved']);
                                                                $supervisorRejected = ($s === 'rejected') && !$supervisorDone;
                                                                $adminDone = ($s === 'approved');
                                                                $adminRejected = ($s === 'rejected') && $supervisorDone;
                                                            }
                                                            // Staff Flow: Self -> Super Admin
                                                            else if ($isStaff) {
                                                                $selfDone = true;
                                                                // Super Admin approves = 'approved' status (or 'approved_by_superadmin' in some cases)
                                                                $superadminDone = ($s === 'approved' || $s === 'approved_by_superadmin');
                                                                $superadminRejected = ($s === 'rejected');
                                                            }
                                                        @endphp

                                                        @if($isEmployee)
                                                            {{-- EMPLOYEE FLOW: Self -> Supervisor -> Admin --}}
                                                            {{-- Self --}}
                                                            <div class="flex flex-col items-center gap-0.5">
                                                                <div
                                                                    class="w-7 h-7 rounded-full bg-green-500 flex items-center justify-center">
                                                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"
                                                                        stroke="currentColor">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="2" d="M5 13l4 4L19 7" />
                                                                    </svg>
                                                                </div>
                                                                <span class="text-[10px] font-semibold text-slate-700">Self</span>
                                                            </div>

                                                            {{-- Supervisor --}}
                                                            <div class="flex flex-col items-center gap-0.5">
                                                                <div
                                                                    class="w-7 h-7 rounded-full {{ $supervisorDone ? 'bg-green-500' : ($supervisorRejected ? 'bg-red-500' : 'bg-slate-200') }} flex items-center justify-center">
                                                                    @if($supervisorDone)
                                                                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"
                                                                            stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                                stroke-width="2" d="M5 13l4 4L19 7" />
                                                                        </svg>
                                                                    @elseif($supervisorRejected)
                                                                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"
                                                                            stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                                stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                                        </svg>
                                                                    @else
                                                                        <div class="w-2 h-2 rounded-full bg-slate-400"></div>
                                                                    @endif
                                                                </div>
                                                                <span
                                                                    class="text-[10px] font-semibold text-slate-700">Supervisor</span>
                                                            </div>

                                                            {{-- Admin --}}
                                                            <div class="flex flex-col items-center gap-0.5">
                                                                <div
                                                                    class="w-7 h-7 rounded-full {{ $adminDone ? 'bg-green-500' : ($adminRejected ? 'bg-red-500' : 'bg-slate-200') }} flex items-center justify-center">
                                                                    @if($adminDone)
                                                                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"
                                                                            stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                                stroke-width="2" d="M5 13l4 4L19 7" />
                                                                        </svg>
                                                                    @elseif($adminRejected)
                                                                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"
                                                                            stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                                stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                                        </svg>
                                                                    @else
                                                                        <div class="w-2 h-2 rounded-full bg-slate-400"></div>
                                                                    @endif
                                                                </div>
                                                                <span class="text-[10px] font-semibold text-slate-700">Admin</span>
                                                            </div>

                                                        @elseif($isStaff)
                                                            {{-- STAFF FLOW: Self -> Super Admin --}}
                                                            {{-- Self --}}
                                                            <div class="flex flex-col items-center gap-0.5">
                                                                <div
                                                                    class="w-7 h-7 rounded-full bg-green-500 flex items-center justify-center">
                                                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"
                                                                        stroke="currentColor">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="2" d="M5 13l4 4L19 7" />
                                                                    </svg>
                                                                </div>
                                                                <span class="text-[10px] font-semibold text-slate-700">Self</span>
                                                            </div>

                                                            {{-- Super Admin --}}
                                                            <div class="flex flex-col items-center gap-0.5">
                                                                <div
                                                                    class="w-7 h-7 rounded-full {{ $superadminDone ? 'bg-green-500' : ($superadminRejected ? 'bg-red-500' : 'bg-slate-200') }} flex items-center justify-center">
                                                                    @if($superadminDone)
                                                                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"
                                                                            stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                                stroke-width="2" d="M5 13l4 4L19 7" />
                                                                        </svg>
                                                                    @elseif($superadminRejected)
                                                                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"
                                                                            stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                                stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                                        </svg>
                                                                    @else
                                                                        <div class="w-2 h-2 rounded-full bg-slate-400"></div>
                                                                    @endif
                                                                </div>
                                                                <span class="text-[10px] font-semibold text-slate-700">Super
                                                                    Admin</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            {{-- Status Column with Cancel Button --}}
                                            <td class="px-6 py-5 text-center">
                                                <div class="flex items-center justify-center gap-4">
                                                    <div>
                                                        @if($leave->status === 'pending')
                                                            <span style="background-color: #FB923C;"
                                                                class="text-white text-xs font-bold py-1.5 px-3 rounded-md">Pending</span>
                                                        @elseif($leave->status === 'approved' || $leave->status === 'approved_by_superadmin')
                                                            <span style="background-color: #4ADE80;"
                                                                class="text-white text-xs font-bold py-1.5 px-3 rounded-md">Approved</span>
                                                        @elseif($leave->status === 'approved_by_supervisor')
                                                            <span style="background-color: #60A5FA;"
                                                                class="text-white text-xs font-bold py-1.5 px-3 rounded-md">Pending
                                                                Admin</span>
                                                        @elseif($leave->status === 'rejected')
                                                            <span style="background-color: #F87171;"
                                                                class="text-white text-xs font-bold py-1.5 px-3 rounded-md">Rejected</span>
                                                        @elseif($leave->status === 'cancelled')
                                                            <span
                                                                class="bg-slate-300 text-slate-800 text-xs font-bold py-1.5 px-3 rounded-md">Cancelled</span>
                                                        @else
                                                            <span
                                                                class="bg-slate-200 text-slate-800 text-xs font-bold py-1.5 px-3 rounded-md">{{ ucfirst(str_replace('_', ' ', $leave->status)) }}</span>
                                                        @endif
                                                    </div>

                                                    {{-- Cancel Cross Button for All Rows --}}
                                                    @php
                                                        $showCancel = in_array($leave->status, ['pending', 'approved', 'approved_by_supervisor', 'approved_by_superadmin'])
                                                            && $leave->start_date
                                                            && \Carbon\Carbon::today()->lessThan($leave->start_date);
                                                    @endphp
                                                    @if($showCancel)
                                                        <form action="{{ route('leaves.cancel', $leave) }}" method="POST" data-skip-global-loader="true"
                                                            onsubmit="return confirm('Are you sure you want to cancel this leave request?');">
                                                            @csrf
                                                            <button type="submit"
                                                                class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-red-500 hover:bg-red-600 shadow-sm transition-colors"
                                                                title="Cancel Leave" aria-label="Cancel Leave">
                                                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                                    </path>
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-12 text-center">
                                                <div class="flex flex-col items-center justify-center">
                                                    <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                                        </path>
                                                    </svg>
                                                    <p class="text-slate-500 font-medium">No leave requests yet</p>
                                                    <p class="text-slate-400 text-sm mt-1">Start by applying for a leave using
                                                        the button above.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Apply Leave Modal -->
    <div id="apply-leave-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden p-4">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"
            onclick="document.getElementById('apply-leave-modal').classList.add('hidden')"></div>

        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl z-10 max-h-[90vh] overflow-y-auto flex flex-col">
            <div style="background: linear-gradient(135deg, #2563EB 0%, #1d4ed8 100%);"
                class="px-6 py-5 flex items-center justify-between flex-shrink-0">
                <div>
                    <h3 class="text-xl font-bold text-white">Apply For Leave</h3>
                    <p class="text-blue-100 text-sm mt-1">Submit your leave request for approval</p>
                </div>
                <button onclick="document.getElementById('apply-leave-modal').classList.add('hidden')"
                    class="text-blue-100 hover:text-white transition-colors flex-shrink-0 ml-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <form action="{{ route('leaves.store') }}" method="POST" class="p-8 space-y-6 flex-1 overflow-y-auto">
                @csrf

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">From Date</label>
                        <input type="date" name="start_date" id="start_date" required min="{{ date('Y-m-d') }}" value="{{ old('start_date') }}"
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm focus:outline-none transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">To Date</label>
                        <input type="date" name="end_date" id="end_date" required min="{{ date('Y-m-d') }}" value="{{ old('end_date') }}"
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm focus:outline-none transition-colors">
                    </div>
                </div>

                <div>
                    <label
                        class="flex items-center gap-3 p-4 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50 transition-colors">
                        <input type="checkbox" name="is_half_day" id="is_half_day" value="1" {{ old('is_half_day') ? 'checked' : '' }}
                            class="w-4 h-4 text-blue-600 cursor-pointer">
                        <div>
                            <p class="font-semibold text-slate-700">Apply as Half Day Leave</p>
                            <p class="text-xs text-slate-500 mt-0.5">If selected, only 0.5 day will be deducted from leave balance.</p>
                        </div>
                    </label>
                </div>

                <!-- System Info Message -->
                <div style="background-color: #EFF6FF; border-color: #BFDBFE;" class="border rounded-lg p-4">
                    <p class="text-blue-900 text-sm"><strong>Note:</strong> Leave type (Paid/Unpaid) will be determined
                        automatically based on your leave balance.</p>
                </div>

                <div id="leave_category_section">
                    <label class="block text-sm font-semibold text-slate-700 mb-3">Leave Category</label>
                    <div class="space-y-3">
                        <label
                            class="flex items-center gap-3 p-4 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50 transition-colors">
                            <input type="radio" name="leave_category" value="planned" {{ old('leave_category') === 'planned' ? 'checked' : '' }}
                                class="w-4 h-4 text-blue-600 cursor-pointer">
                            <div>
                                <p class="font-semibold text-slate-700">Planned Leave</p>
                                <p class="text-xs text-slate-500 mt-0.5">Requires 7 days notice</p>
                            </div>
                        </label>
                        <label
                            class="flex items-center gap-3 p-4 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50 transition-colors">
                            <input type="radio" name="leave_category" value="emergency" {{ old('leave_category') === 'emergency' ? 'checked' : '' }}
                                class="w-4 h-4 text-blue-600 cursor-pointer">
                            <div>
                                <p class="font-semibold text-slate-700">Emergency Leave</p>
                                <p class="text-xs text-slate-500 mt-0.5">Only for today or tomorrow</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Reason for Leave</label>
                    <textarea name="reason" rows="3" required placeholder="e.g. Emergency, Medical, Family function"
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm focus:outline-none transition-colors resize-none">{{ old('reason') }}</textarea>
                </div>

                <div class="flex items-center justify-end pt-4 border-t border-slate-100 flex-shrink-0">
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="document.getElementById('apply-leave-modal').classList.add('hidden')"
                            class="px-6 py-2.5 border border-slate-300 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 transition-colors">Cancel</button>
                        <button type="submit"
                            class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold transition-colors">Submit
                            Request</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Update end_date min value when start_date changes
        document.getElementById('start_date').addEventListener('change', function () {
            const startDate = this.value;
            const endDateInput = document.getElementById('end_date');
            const isHalfDayInput = document.getElementById('is_half_day');

            if (startDate) {
                endDateInput.min = startDate;

                if (isHalfDayInput.checked) {
                    endDateInput.value = startDate;
                }

                // If end_date is before start_date, clear it
                if (endDateInput.value && endDateInput.value < startDate) {
                    endDateInput.value = '';
                }
            }
        });

        const halfDayCheckbox = document.getElementById('is_half_day');
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');
        const leaveCategorySection = document.getElementById('leave_category_section');
        const leaveCategoryInputs = document.querySelectorAll('input[name="leave_category"]');

        function syncHalfDayFields() {
            if (halfDayCheckbox.checked) {
                endDateInput.setAttribute('readonly', 'readonly');
                leaveCategorySection.classList.add('opacity-60');
                leaveCategoryInputs.forEach(input => input.removeAttribute('required'));

                if (startDateInput.value) {
                    endDateInput.value = startDateInput.value;
                }
            } else {
                endDateInput.removeAttribute('readonly');
                leaveCategorySection.classList.remove('opacity-60');
                leaveCategoryInputs.forEach(input => input.setAttribute('required', 'required'));
            }
        }

        halfDayCheckbox.addEventListener('change', syncHalfDayFields);
        syncHalfDayFields();
    </script>
@endsection