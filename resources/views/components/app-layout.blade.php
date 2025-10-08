<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 'sans': ['Poppins', 'sans-serif'], },
                    colors: {
                        'brand-cream': '#F5EFE6', 'brand-cream-dark': '#EAE3D2',
                        'brand-olive': '#557153', 'brand-olive-dark': '#435942',
                        'brand-text': '#3D403A'
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- [WAJIB] Menambahkan Alpine.JS untuk interaktivitas -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="font-sans antialiased">
    @auth
        <!-- Container utama dengan state Alpine.js untuk sidebar -->
        <div x-data="{ sidebarCollapsed: false, sidebarOpen: false }" class="flex min-h-screen bg-gray-100">

            <!-- Sidebar Desktop yang bisa diciutkan -->
            <aside :class="sidebarCollapsed ? 'w-20' : 'w-64'"
                class="bg-white border-r border-gray-200 hidden lg:flex transition-all duration-300">
                <x-navigation />
            </aside>

            <!-- Latar belakang gelap untuk mobile saat sidebar terbuka -->
            <div x-show="sidebarOpen" class="fixed inset-0 z-30 bg-black bg-opacity-50 lg:hidden"
                x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0"
                x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-end="opacity-0"></div>

            <!-- Sidebar Mobile (Drawer) -->
            <aside x-show="sidebarOpen" @click.away="sidebarOpen = false"
                class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-white lg:hidden"
                x-transition:enter="transition ease-in-out duration-300 transform"
                x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full">
                <x-navigation />
            </aside>

            <!-- Area Konten Utama -->
            <div class="flex-1 flex flex-col">
                <!-- Header Konten (Judul, Hamburger, dan Logout) -->
                @if (isset($header))
                    <header class="bg-brand-cream shadow border-b border-gray-200">
                        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                            <div class="flex justify-between items-center">
                                <!-- Sisi Kiri: Hamburger (Mobile) & Judul -->
                                <div class="flex items-center">
                                    <button @click="sidebarOpen = true" class="lg:hidden text-gray-500 mr-4">
                                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                                        </svg>
                                    </button>
                                    {{ $header }}
                                </div>
                                <!-- Sisi Kanan: User Dropdown (Logout) -->
                                <div x-data="{ dropdownOpen: false }" class="relative">
                                    <button @click="dropdownOpen = !dropdownOpen" class="flex items-center space-x-2">
                                        <img class="h-9 w-9 rounded-full object-cover"
                                            src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama) }}&background=557153&color=fff"
                                            alt="User Avatar">
                                        <span
                                            class="font-semibold text-brand-text hidden md:inline">{{ strtok(Auth::user()->nama, " ") }}</span>
                                        <svg class="h-5 w-5 text-gray-400 hidden md:inline" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                    <div x-show="dropdownOpen" @click.away="dropdownOpen = false" x-transition
                                        class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit"
                                                class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                                Log Out
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </header>
                @endif

                <!-- Konten Halaman Utama (dari $slot) -->
                <main class="flex-grow p-4 sm:p-6 lg:p-8">
                    {{ $slot }}
                </main>
            </div>
        </div>
    @else
        <!-- Layout untuk halaman tamu (login) -->
        <div class="min-h-screen bg-gray-200">
            <main>
                {{ $slot }}
            </main>
        </div>
    @endauth

    <!-- Scripts di akhir body -->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>

</html>