{{-- Responsive Page Wrapper Component --}}
@props(['title' => '', 'subtitle' => '', 'showBack' => true, 'headerActions' => ''])

<div class="flex h-screen overflow-hidden bg-[#F8F9FB] font-sans"
    x-data="{ sidebarOpen: window.innerWidth >= 1024, mobileMenuOpen: false }">
    {{-- Sidebar --}}
    <x-sidebar :role="Auth::user()->isSuperAdmin() ? 'superadmin' : (Auth::user()->isAdmin() ? 'admin' : (Auth::user()->isSupervisor() ? 'supervisor' : 'employee'))" />

    {{-- Main Content --}}
    <main class="flex-1 flex flex-col h-full overflow-hidden relative z-0">
        {{-- Mobile Header with Menu Button --}}
        <div
            class="lg:hidden bg-white border-b border-gray-200 px-4 py-3 flex items-center justify-between sticky top-0 z-30">
            <button @click="mobileMenuOpen = true"
                class="p-2 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>
            <h1 class="text-base font-bold text-slate-800 truncate">{{ $title }}</h1>
            <div class="w-10"></div>
        </div>

        {{-- Desktop Top Header --}}
        <div class="hidden lg:flex items-center justify-between px-4 sm:px-6 lg:px-8 py-4 sm:py-6 bg-white shrink-0">
            <div class="flex items-center gap-3 sm:gap-4 min-w-0 flex-1">
                @if($showBack)
                    <button onclick="history.back()"
                        class="text-slate-400 hover:text-slate-600 transition-colors p-1 rounded-full hover:bg-slate-100 shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                    </button>
                @endif
                <div class="min-w-0 flex-1">
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-slate-800 truncate">{{ $title }}</h1>
                    @if($subtitle)
                        <p class="text-slate-500 text-xs sm:text-sm mt-1">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>
            @if($headerActions)
                <div class="ml-4 shrink-0">
                    {{ $headerActions }}
                </div>
            @endif
        </div>

        {{-- Content Scroll Area --}}
        <div class="flex-1 overflow-y-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
            {{ $slot }}
        </div>
    </main>
</div>