<nav x-data="{ open: true }" class="flex flex-col h-full text-brand-text bg-white shadow-lg">

    <!-- Logo -->
    <div class="h-20 flex items-center justify-center font-bold text-2xl text-brand-olive shrink-0">
        <span x-show="!sidebarCollapsed" class="transition-opacity duration-300">ANJAY AHOK</span>
        <span x-show="sidebarCollapsed" class="transition-opacity duration-300">L</span>
    </div>

    <!-- Menu Utama -->
    <div class="flex-grow p-4 space-y-2 overflow-y-auto">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
            class="flex items-center p-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('dashboard') ? 'bg-brand-olive text-white' : 'hover:bg-brand-cream text-gray-700' }}">
            <svg class="h-6 w-6 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h7.5" />
            </svg>
            <span x-show="!sidebarCollapsed" class="ml-4 font-medium">Dashboard</span>
        </a>

        {{-- Tampilkan menu ini HANYA untuk ADMIN --}}
        @if (auth()->user()->role == 'admin')
            <a href="{{ route('outlet.index') }}"
                class="flex items-center p-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('outlet.*') ? 'bg-brand-olive text-white' : 'hover:bg-brand-cream text-gray-700' }}">
                <svg class="h-6 w-6 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.25M5.25 9h13.5m-13.5 0a3 3 0 01-3-3V7.5a3 3 0 013-3h13.5a3 3 0 013 3v1.5a3 3 0 01-3 3m-13.5 0h13.5" />
                </svg>
                <span x-show="!sidebarCollapsed" class="ml-4 font-medium">Outlet</span>
            </a>
            <a href="{{ route('paket.index') }}"
                class="flex items-center p-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('paket.*') ? 'bg-brand-olive text-white' : 'hover:bg-brand-cream text-gray-700' }}">
                <svg class="h-6 w-6 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="ml-4 font-medium">Paket</span>
            </a>
            <a href="{{ route('pengguna.index') }}"
                class="flex items-center p-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('pengguna.*') ? 'bg-brand-olive text-white' : 'hover:bg-brand-cream text-gray-700' }}">
                <svg class="h-6 w-6 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-4.663l.001.109m-8.374-4.664c.606.329 1.262.529 1.964.529s1.358-.2 1.964-.529M3 13.5a3 3 0 116 0 3 3 0 01-6 0z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="ml-4 font-medium">Pengguna</span>
            </a>
            <a href="{{ route('aktivitas.index') }}"
                class="flex items-center p-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('aktivitas.*') ? 'bg-brand-olive text-white' : 'hover:bg-brand-cream text-gray-700' }}">
                <svg class="h-6 w-6 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"
                    ></svg>
                <span x-show="!sidebarCollapsed" class="ml-4 font-medium">Aktivitas</span>
            </a>
            
        @endif

        {{-- Tampilkan menu ini untuk ADMIN dan KASIR --}}
        @if (in_array(auth()->user()->role, ['admin', 'kasir']))
            <a href="{{ route('pelanggan.index') }}"
                class="flex items-center p-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('pelanggan.*') ? 'bg-brand-olive text-white' : 'hover:bg-brand-cream text-gray-700' }}">
                <svg class="h-6 w-6 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m-7.5-2.964A3 3 0 0110.5 9.75v-.75a3 3 0 013-3h.75a3 3 0 013 3v.75a3 3 0 01-3 3h-.75a3 3 0 01-3-3zM9 11.25v2.25a3 3 0 003 3h.75a3 3 0 003-3v-2.25A3 3 0 0013.5 9h-.75a3 3 0 00-3 3z" />
                </svg>
                <span x-show="!sidebarCollapsed" class="ml-4 font-medium">Pelanggan</span>
            </a>
            <a href="{{ route('transaksi.index') }}"
                class="flex items-center p-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('transaksi.*') ? 'bg-brand-olive text-white' : 'hover:bg-brand-cream text-gray-700' }}">
                <svg class="h-6 w-6 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
                <span x-show="!sidebarCollapsed" class="ml-4 font-medium">Transaksi</span>
            </a>
        @endif

        {{-- Tampilkan menu ini untuk SEMUA ROLE --}}
        <a href="{{ route('laporan.index') }}"
            class="flex items-center p-3 rounded-lg transition-colors duration-200 {{ request()->routeIs('laporan.*') ? 'bg-brand-olive text-white' : 'hover:bg-brand-cream text-gray-700' }}">
            <svg class="h-6 w-6 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
            <span x-show="!sidebarCollapsed" class="ml-4 font-medium">Laporan</span>
        </a>
    </div>

    <!-- Tombol Collapse & Tanggal -->
    <div class="shrink-0 p-4 border-t border-gray-200">
        <div x-show="!sidebarCollapsed" class="text-center text-xs text-gray-400">
            {{ \Carbon\Carbon::now()->format('l, j F Y') }}
        </div>
        <button @click="sidebarCollapsed = !sidebarCollapsed"
            class="mt-4 w-full flex justify-center items-center p-2 bg-brand-olive text-white rounded-full">
            <svg x-bind:class="sidebarCollapsed ? '' : 'rotate-180'" class="h-5 w-5 transition-transform duration-300"
                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
            </svg>
        </button>
    </div>
</nav>