<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-text leading-tight">
            {{ __('Generate Laporan') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <!-- Kartu Form Filter -->
        <div class="bg-white overflow-hidden rounded-xl border border-gray-200 shadow-sm">
            <div class="p-6">
                <h3 class="text-lg font-semibold text-brand-text">Filter Laporan</h3>
                <form method="GET" action="{{ route('laporan.index') }}">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-4">
                        <div>
                            <label for="tanggal_awal" class="block font-medium text-sm text-gray-700">Tanggal
                                Awal</label>
                            <input type="date" name="tanggal_awal" id="tanggal_awal" value="{{ $tanggal_awal }}"
                                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50">
                        </div>
                        <div>
                            <label for="tanggal_akhir" class="block font-medium text-sm text-gray-700">Tanggal
                                Akhir</label>
                            <input type="date" name="tanggal_akhir" id="tanggal_akhir" value="{{ $tanggal_akhir }}"
                                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50">
                        </div>
                        <div class="self-end">
                            <button type="submit"
                                class="w-full justify-center px-4 py-2 bg-brand-olive border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-brand-olive-dark">
                                Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Kartu Tabel Hasil Laporan -->
        <div class="bg-white overflow-hidden rounded-xl border border-gray-200 shadow-sm">
            <div class="p-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-brand-text">Hasil Laporan Transaksi</h3>
                        <p class="text-sm text-gray-500">Periode:
                            {{ \Carbon\Carbon::parse($tanggal_awal)->format('d M Y') }} s/d
                            {{ \Carbon\Carbon::parse($tanggal_akhir)->format('d M Y') }}</p>
                    </div>
                    @if($transaksis->count() > 0)
                        <div class="flex space-x-2 mt-4 md:mt-0">
                            <a href="{{ route('laporan.pdf', ['tanggal_awal' => $tanggal_awal, 'tanggal_akhir' => $tanggal_akhir]) }}"
                                target="_blank"
                                class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500">
                                <i class="fa-solid fa-file-pdf mr-2"></i> PDF
                            </a>
                            <a href="{{ route('laporan.excel', ['tanggal_awal' => $tanggal_awal, 'tanggal_akhir' => $tanggal_akhir]) }}"
                                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500">
                                <i class="fa-solid fa-file-excel mr-2"></i> Excel
                            </a>
                        </div>
                    @endif
                </div>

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
                                    class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Tgl
                                    Transaksi</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                                    Status</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">
                                    Pembayaran</th>
                                <th scope="col"
                                    class="px-6 py-3 text-center font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($transaksis as $transaksi)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-brand-text">
                                        {{ $transaksi->kode_invoice }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $transaksi->member->nama }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                        {{ \Carbon\Carbon::parse($transaksi->tgl)->format('d-m-Y H:i') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                        {{ strtoupper($transaksi->status) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                                        {{ strtoupper($transaksi->dibayar) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if ($transaksi->dibayar == 'belum_dibayar')
                                            <form action="{{ route('transaksi.bayar', $transaksi) }}" method="POST"
                                                class="form-bayar">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-xs font-medium text-white hover:bg-blue-500">
                                                    Bayar
                                                </button>
                                            </form>
                                        @else
                                            <span
                                                class="inline-flex items-center px-3 py-1 font-semibold text-xs text-green-700 bg-green-100 rounded-full">
                                                Lunas
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">Tidak ada data transaksi
                                        pada rentang tanggal ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const bayarForms = document.querySelectorAll('.form-bayar');
            bayarForms.forEach(form => {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    Swal.fire({
                        title: 'Konfirmasi Pembayaran',
                        text: "Anda yakin ingin menandai transaksi ini sebagai lunas?",
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, sudah dibayar!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        </script>
    @endpush
</x-app-layout>