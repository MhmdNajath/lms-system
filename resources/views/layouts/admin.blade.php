<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LMS') }} - @yield('title', 'Dashboard')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles

        <!-- Alpine.js cloak style -->
        <style>
            [x-cloak] { display: none !important; }

            /* Prevent layout shift on load */
            .min-h-screen {
                min-height: 100vh;
            }

            /* Ensure sidebar space is maintained */
            @media (min-width: 1024px) {
                .lg\:ml-64 {
                    margin-left: 16rem;
                }
            }

            /* Pulse animation for buttons */
            @keyframes pulse-hover {
                0%, 100% {
                    transform: scale(1);
                    box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7);
                }
                50% {
                    transform: scale(1.05);
                    box-shadow: 0 0 0 10px rgba(59, 130, 246, 0);
                }
            }

            @keyframes pulse-hover-red {
                0%, 100% {
                    transform: scale(1);
                    box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
                }
                50% {
                    transform: scale(1.05);
                    box-shadow: 0 0 0 10px rgba(239, 68, 68, 0);
                }
            }

            @keyframes pulse-hover-green {
                0%, 100% {
                    transform: scale(1);
                    box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
                }
                50% {
                    transform: scale(1.05);
                    box-shadow: 0 0 0 10px rgba(34, 197, 94, 0);
                }
            }

            .btn-pulse:hover {
                animation: pulse-hover 1s infinite;
            }

            .btn-pulse-red:hover {
                animation: pulse-hover-red 1s infinite;
            }

            .btn-pulse-green:hover {
                animation: pulse-hover-green 1s infinite;
            }

            /* Sidebar link hover animations */
            @keyframes sidebar-glow {
                0%, 100% {
                    transform: scale(1);
                    box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.5);
                }
                50% {
                    transform: scale(1.05);
                    box-shadow: 0 0 15px rgba(99, 102, 241, 0.6);
                }
            }

            .sidebar-link-hover:hover {
                animation: sidebar-glow 0.6s ease-in-out;
            }

            /* Icon pulse effect in sidebar */
            @keyframes icon-pulse {
                0%, 100% {
                    transform: scale(1);
                }
                50% {
                    transform: scale(1.2);
                }
            }

            .sidebar-link-hover:hover svg {
                animation: icon-pulse 0.6s ease-in-out;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-50">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
            <!-- Sidebar -->
            <x-sidebar />

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col lg:ml-64">
                <!-- Top Navbar -->
                <x-navbar />

                <!-- Page Content -->
                <main class="flex-1 p-6 overflow-y-auto">
                    <!-- Success/Error Messages for SweetAlert -->
                    @if(session('success'))
                        <div data-success-message="{{ session('success') }}" style="display: none;"></div>
                    @endif
                    @if(session('error'))
                        <div data-error-message="{{ session('error') }}" style="display: none;"></div>
                    @endif

                    <!-- Page Header -->
                    @if(isset($header))
                        <div class="mb-6">
                            <h1 class="text-2xl font-bold text-gray-800">{{ $header }}</h1>
                        </div>
                    @endif

                    <!-- Main Content -->
                    @yield('content')
                </main>
            </div>
        </div>

        @livewireScripts

        <!-- Alpine.js for interactive components -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        @stack('scripts')
    </body>
</html>
