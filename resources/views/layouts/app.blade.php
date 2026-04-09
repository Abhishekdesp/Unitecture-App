<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Unitecture') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <!-- Custom Centered Loader -->
    <style>
        [x-cloak] {
            display: none !important;
        }

        .loader-spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #2563EB;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Ensure all rounded images are perfect circles */
        img.rounded-full {
            aspect-ratio: 1 / 1 !important;
            object-fit: cover !important;
            flex-shrink: 0 !important;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const loader = document.createElement('div');
            loader.id = 'global-loader';
            loader.className = 'fixed inset-0 z-[200] bg-white/80 backdrop-blur-sm flex items-center justify-center hidden';
            loader.innerHTML = '<div class="loader-spinner"></div>';
            document.body.appendChild(loader);

            const showLoader = () => loader.classList.remove('hidden');

            document.querySelectorAll('form').forEach(form => {
                if (form.dataset.skipGlobalLoader === 'true') {
                    return;
                }

                form.addEventListener('submit', () => showLoader());
            });

            document.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', (e) => {
                    const url = link.href; // Get absolute URL

                    // Ignore external links, new tabs, or hash links
                    if (!url || link.target === '_blank' || url.includes('#')) return;

                    // Ensure it's an internal link
                    if (!url.startsWith(window.location.origin)) return;

                    // Exclude download/export keywords
                    if (url.includes('export') || url.includes('download')) return;

                    showLoader();
                });
            });

            // Fix for Back Button (BFCache): Hide loader when page is shown again
            window.addEventListener('pageshow', (event) => {
                loader.classList.add('hidden');
            });
        });
    </script>

    <!-- Scripts -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Responsive Meta and Styles -->
    <style>
        /* Mobile Responsive Utilities */
        @media (max-width: 768px) {
            .mobile-menu-overlay {
                position: fixed;
                inset: 0;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 40;
                transition: opacity 0.3s ease;
            }

            .mobile-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 280px;
                z-index: 50;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .mobile-sidebar.open {
                transform: translateX(0);
            }

            /* Hide desktop sidebar on mobile */
            .desktop-sidebar {
                display: none;
            }

            /* Responsive table styles */
            .responsive-table-wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .responsive-table {
                min-width: 600px;
            }
        }

        @media (min-width: 769px) {
            .mobile-menu-btn {
                display: none;
            }

            .mobile-sidebar {
                position: relative;
                transform: none;
            }
        }
    </style>
</head>

<body class="font-sans antialiased text-slate-800 bg-[#F8F9FB]">
    <div id="app" class="relative" x-data="{ sidebarOpen: window.innerWidth >= 769, mobileMenuOpen: false }">
        @yield('content')

        <!-- Flash Messages / Alerts - LARGE BANNER STYLE -->
        @if ($errors->any())
            <div id="error-alert"
                class="fixed top-0 left-0 right-0 z-50 w-full animate-in slide-in-from-top-2 duration-300">
                <div class="w-full px-4 sm:px-6 py-4 sm:py-5 shadow-xl bg-gradient-to-r from-red-500 to-red-600">
                    <div class="max-w-7xl mx-auto flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3 flex-1">
                            <div class="text-3xl sm:text-4xl font-bold text-white flex-shrink-0">✕</div>
                            <div class="flex-1">
                                <p class="text-white text-lg sm:text-xl font-bold">Validation Error</p>
                                <div class="text-white/90 text-sm mt-2 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <p>• {{ $error }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <button type="button" class="text-white hover:text-white/80 text-3xl font-bold flex-shrink-0 p-2"
                            onclick="document.getElementById('error-alert').remove()">
                            ×
                        </button>
                    </div>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div id="error-alert-session"
                class="fixed top-0 left-0 right-0 z-50 w-full animate-in slide-in-from-top-2 duration-300">
                <div class="w-full px-4 sm:px-6 py-4 sm:py-5 shadow-xl bg-gradient-to-r from-red-500 to-red-600">
                    <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 flex-1">
                            <div class="text-3xl sm:text-4xl font-bold text-white">✕</div>
                            <div>
                                <p class="text-white text-lg sm:text-xl font-bold">Error!</p>
                                <p class="text-white/90 text-sm mt-1">{{ session('error') }}</p>
                            </div>
                        </div>
                        <button type="button" class="text-white hover:text-white/80 text-3xl font-bold p-2"
                            onclick="document.getElementById('error-alert-session').remove();">
                            ×
                        </button>
                    </div>
                </div>
            </div>
            <script>
                setTimeout(() => {
                    const alert = document.getElementById('error-alert-session');
                    if (alert) {
                        alert.style.opacity = '0';
                        alert.style.transition = 'opacity 0.3s ease-in';
                        setTimeout(() => alert.remove(), 300);
                    }
                }, 5000);
            </script>
        @endif

        @if (session('leave_credit_message'))
            <div id="leave-credit-alert"
                class="fixed inset-0 z-50 pointer-events-none flex items-start justify-center pt-20 px-4">
                <div
                    class="pointer-events-auto w-full max-w-2xl rounded-xl shadow-2xl bg-gradient-to-r from-green-500 to-emerald-600 border border-green-400/40 animate-in slide-in-from-top-2 duration-300">
                    <div class="px-5 sm:px-6 py-4 sm:py-5 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <div class="text-3xl font-bold text-white flex-shrink-0">✓</div>
                            <div class="min-w-0">
                                <p class="text-white text-base sm:text-lg font-bold">Leave Credited</p>
                                <p class="text-white/95 text-sm sm:text-base mt-1 break-words">{{ session('leave_credit_message') }}</p>
                            </div>
                        </div>
                        <button type="button" class="text-white hover:text-white/80 text-2xl font-bold p-1"
                            onclick="document.getElementById('leave-credit-alert').remove();">
                            ×
                        </button>
                    </div>
                </div>
            </div>
            <script>
                setTimeout(() => {
                    const alert = document.getElementById('leave-credit-alert');
                    if (alert) {
                        alert.style.opacity = '0';
                        alert.style.transition = 'opacity 0.3s ease-in';
                        setTimeout(() => alert.remove(), 300);
                    }
                }, 5000);
            </script>
        @endif
    </div>

    {{-- Flash Messages - Now displayed prominently at top --}}

    {{-- Error popup removed - errors now shown inline at page top --}}
</body>

</html>