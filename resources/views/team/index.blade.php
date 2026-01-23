@extends('layouts.app')

@section('content')
    <div class="flex h-screen bg-gray-50 overflow-hidden" x-data="{ sidebarOpen: true }">
        <x-sidebar :role="auth()->user()->isAdmin() ? 'admin' : (auth()->user()->isSupervisor() ? 'supervisor' : 'employee')" />

        <div class="flex-1 flex flex-col overflow-hidden transition-all duration-300">
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-[#F8F9FB]">
                <div class="w-full px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
                    <!-- Header -->
                    <div class="mb-8">
                        <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-slate-800">My Team</h2>
                        <p class="text-slate-400 text-xs sm:text-sm mt-1 font-medium">Overview of your team members</p>
                    </div>

                    @if($team->isEmpty())
                        <div class="flex flex-col items-center justify-center py-12 sm:py-16 bg-white rounded-lg sm:rounded-2xl border border-slate-100 shadow-sm">
                            <div class="w-12 h-12 sm:w-16 sm:h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-base sm:text-lg font-bold text-slate-700">No Team Members Found</h3>
                            <p class="text-slate-400 text-xs sm:text-sm mt-1 text-center px-4">You don't have any team members assigned to you yet.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4 md:gap-6">
                            @foreach($team as $member)
                                <div class="bg-white rounded-lg sm:rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all duration-200 p-4 sm:p-6 group">
                                    <!-- Top Section with Image and Status -->
                                    <div class="flex flex-col items-center text-center mb-4 sm:mb-5">
                                        <!-- Profile Image / Avatar -->
                                        <div class="w-20 h-20 sm:w-24 sm:h-24 mb-3 sm:mb-4 rounded-full overflow-hidden border-2 sm:border-4 border-indigo-100 shadow-md bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center flex-shrink-0">
                                            @if($member->profile_image)
                                                <img src="{{ $member->profile_image }}" 
                                                    alt="{{ $member->full_name }}" 
                                                    class="w-full h-full object-cover"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                <span class="hidden w-full h-full items-center justify-center text-white font-bold text-lg sm:text-2xl">
                                                    {{ strtoupper(substr($member->full_name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $member->full_name)[1] ?? '', 0, 1)) }}
                                                </span>
                                            @else
                                                <span class="w-full h-full flex items-center justify-center text-white font-bold text-lg sm:text-2xl">
                                                    {{ strtoupper(substr($member->full_name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $member->full_name)[1] ?? '', 0, 1)) }}
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Name and Role -->
                                        <h3 class="text-sm sm:text-base md:text-lg font-bold text-slate-900 line-clamp-2">{{ $member->full_name }}</h3>
                                        <p class="text-xs sm:text-sm text-indigo-600 font-semibold mt-0.5">{{ $member->role->name ?? 'Employee' }}</p>

                                        <!-- Status Badge -->
                                        <span class="inline-flex items-center px-2 sm:px-3 py-1 mt-2 rounded-full text-xs font-bold capitalize
                                            {{ $member->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $member->status }}
                                        </span>
                                    </div>

                                    <!-- Details Section -->
                                    <div class="space-y-2 sm:space-y-3 mb-4 border-t border-slate-100 pt-4">
                                        <!-- Email -->
                                        <div class="flex items-start gap-2 text-xs sm:text-sm">
                                            <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span class="text-slate-500 break-words line-clamp-2" title="{{ $member->email }}">{{ $member->email }}</span>
                                        </div>
                                        
                                        <!-- Joining Date -->
                                        <div class="flex items-center gap-2 text-xs sm:text-sm text-slate-500">
                                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span>Joined {{ \Carbon\Carbon::parse($member->joining_date)->format('M d, Y') }}</span>
                                        </div>

                                        @if($member->telegram_chat_id)
                                        <!-- Telegram -->
                                        <div class="flex items-center gap-2 text-xs sm:text-sm text-blue-600">
                                            <svg class="w-4 h-4 text-blue-500 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.365-1.337.183-.437-.142-1.336-.262-1.993-.145-.656.108-1.19.324-1.141.744.054.46.422.583.997.842.502.258 1.73.645 2.174.856.464.249.909.229 1.294.08.38-.145 1.4-1.227 1.609-1.616.21-.39.322-.87.287-1.343-.035-.472-.27-.801-.745-.989-.2-.1-.464-.157-.collins-.157-.21-.004-.414.01-.614.027.586-.539 1.487-1.389 2.017-2.04.529-.65.756-1.108.756-1.422 0-.314-.227-.628-.756-1.278z"/>
                                            </svg>
                                            <span>Telegram Linked</span>
                                        </div>
                                        @endif
                                    </div>

                                    <!-- IDs Section -->
                                    <div class="flex flex-col gap-1 pt-3 sm:pt-4 border-t border-slate-100 text-[10px] sm:text-xs text-slate-400 font-mono bg-slate-50 rounded p-2 sm:p-3">
                                        <span class="flex justify-between gap-2">
                                            <span>ID:</span>
                                            <span class="font-semibold text-slate-600">#{{ $member->id }}</span>
                                        </span>
                                        <span class="flex justify-between gap-2">
                                            <span>BioID:</span>
                                            <span class="font-semibold text-slate-600">{{ $member->biometric_id ?? 'N/A' }}</span>
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </main>
        </div>
    </div>
@endsection
