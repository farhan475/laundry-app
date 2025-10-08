<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-text leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8">

        {{-- =============================================== --}}
        {{-- KONTEN UNTUK ADMIN --}}
        {{-- =============================================== --}}
        @if (auth()->user()->role == 'admin')
            <!-- Grid Statistik Admin -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 mb-6">
                @php
                    $cardColors = [
                        'bg-brand-olive',
                        'bg-teal-600',
                        'bg-emerald-600',
                        'bg-green-600',
                        'bg-lime-700',
                    ];
                    $stats = [
                        ['title' => 'Total Outlet', 'value' => $totalOutlet, 'icon' => 'fa-store'],
                        ['title' => 'Total Paket', 'value' => $totalPaket, 'icon' => 'fa-box-archive'],
                        ['title' => 'Total Pengguna', 'value' => $totalPengguna, 'icon' => 'fa-users-gear'],
                        ['title' => 'Total Pelanggan', 'value' => $totalPelanggan, 'icon' => 'fa-users'],
                        ['title' => 'Total Transaksi', 'value' => $totalTransaksi, 'icon' => 'fa-file-invoice-dollar'],
                    ];
                @endphp
                @foreach($stats as $stat)
                    <div
                        class="{{ $cardColors[$loop->index % count($cardColors)] }} text-white p-6 rounded-2xl shadow-lg flex items-center justify-between">
                        <div>
                            <p class="text-4xl font-bold">{{ str_pad($stat['value'], 3, '0', STR_PAD_LEFT) }}</p>
                            <p class="text-sm font-medium">{{ $stat['title'] }}</p>
                        </div>
                        <div class="opacity-75">
                            <i class="fa-solid {{ $stat['icon'] }} fa-3x"></i>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-lg mt-6">
                <h3 class="font-bold text-brand-text mb-4">Grafik Transaksi 7 Hari Terakhir</h3>
                <canvas id="revenueChart"></canvas>
            </div>

            {{-- =============================================== --}}
            {{-- KONTEN UNTUK KASIR --}}
            {{-- =============================================== --}}
        @elseif (auth()->user()->role == 'kasir')
            <div class="bg-white p-8 rounded-xl border border-gray-200 mb-6">
                <h3 class="text-2xl font-bold text-brand-text">Selamat Datang, {{ strtok(Auth::user()->nama, " ") }}!</h3>
                <p class="mt-2 text-gray-600">Siap untuk melayani pelanggan hari ini?</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <a href="{{ route('transaksi.create') }}"
                    class="block bg-brand-olive hover:bg-brand-olive-dark text-white p-8 rounded-xl shadow-sm transition-transform transform hover:-translate-y-1">
                    <h3 class="text-xl font-bold">Entri Transaksi Baru</h3>
                    <p class="mt-2">Klik di sini untuk membuat transaksi laundry baru.</p>
                </a>
                <a href="{{ route('pelanggan.index') }}"
                    class="block bg-brand-olive hover:bg-brand-olive-dark text-white p-8 rounded-xl shadow-sm transition-transform transform hover:-translate-y-1">
                    <h3 class="text-xl font-bold">Data Pelanggan</h3>
                    <p class="mt-2">Klik di sini untuk mengelola data pelanggan.</p>
                </a>
            </div>
            <div class="bg-white overflow-hidden rounded-xl border border-gray-200">
                <div class="p-6">
                    <h3 class="font-semibold text-lg text-brand-text mb-4">5 Transaksi Terakhir Anda</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                                        Invoice</th>
                                    <th scope="col"
                                        class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                                        Pelanggan</th>
                                    <th scope="col"
                                        class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                                        Tanggal</th>
                                    <th scope="col"
                                        class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                                        Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($transaksiTerbaruKasir as $transaksi)
                                    <tr>
                                        <td class="px-4 py-4 whitespace-nowrap"><a
                                                href="{{ route('transaksi.show', $transaksi) }}"
                                                class="text-brand-olive font-semibold hover:underline">{{ $transaksi->kode_invoice }}</a>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">{{ $transaksi->member->nama }}</td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($transaksi->tgl)->format('d M Y') }}</td>
                                        <td class="px-4 py-4 whitespace-nowrap">{{ strtoupper($transaksi->status) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-gray-500">Anda belum membuat transaksi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- =============================================== --}}
            {{-- KONTEN UNTUK OWNER --}}
            {{-- =============================================== --}}
        @elseif (auth()->user()->role == 'owner')
            <!-- Grid Statistik Owner -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-brand-olive text-white p-6 rounded-2xl shadow-lg">
                    <h3 class="text-sm font-medium uppercase">Transaksi Hari Ini</h3>
                    <p class="text-5xl font-bold mt-2">{{ $transaksiHariIni }}</p>
                </div>
                <div class="bg-brand-olive text-white p-6 rounded-2xl shadow-lg">
                    <h3 class="text-sm font-medium uppercase">Transaksi Bulan Ini</h3>
                    <p class="text-5xl font-bold mt-2">{{ $transaksiBulanIni }}</p>
                </div>
                <div class="bg-brand-olive text-white p-6 rounded-2xl shadow-lg">
                    <h3 class="text-sm font-medium uppercase">Pelanggan Baru (Bulan Ini)</h3>
                    <p class="text-5xl font-bold mt-2">{{ $pelangganBaruBulanIni }}</p>
                </div>
            </div>

            <!-- Kartu Tabel Aktivitas Transaksi Terbaru -->
            <div class="bg-white overflow-hidden rounded-xl border border-gray-200">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-brand-text mb-4">Aktivitas Transaksi Terbaru</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                                        Invoice</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                                        Pelanggan</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                                        Outlet</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                                        Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($transaksiTerbaru as $transaksi)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ route('transaksi.show', $transaksi) }}"
                                                class="text-brand-olive font-semibold hover:underline">{{ $transaksi->kode_invoice }}</a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $transaksi->member->nama }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $transaksi->outlet->nama }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                            {{ strtoupper($transaksi->status) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada aktivitas
                                            transaksi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

    </div>

    <!-- [PERBAIKAN] Script lengkap untuk grafik dikembalikan di sini -->
    @push('scripts')
        @if (auth()->user()->role == 'admin' && isset($chartLabels) && isset($chartData))
            <script>
                const labels = @json($chartLabels);
                const data = @json($chartData);
                const ctx = document.getElementById('revenueChart');

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah Transaksi',
                            data: data,
                            backgroundColor: 'rgba(85, 113, 83, 0.5)',
                            borderColor: 'rgba(85, 113, 83, 1)',
                            borderWidth: 1,
                            borderRadius: 5,
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            </script>
        @endif
    @endpush
</x-app-layout>