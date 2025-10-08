<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-brand-text leading-tight">
      Riwayat Transaksi
    </h2>
  </x-slot>

  <div class="bg-white overflow-hidden rounded-xl border border-gray-200">
    <div class="p-6">

      @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-400 text-green-700 rounded-lg" role="alert">
          {{ session('success') }}
        </div>
      @endif

      <div class="flex justify-between items-center mb-6">
        <h3 class="text-lg font-semibold text-brand-text">Daftar Semua Transaksi</h3>

        <div class="flex gap-2">
          {{-- tombol entri baru --}}
          <a href="{{ route('transaksi.create') }}"
             class="inline-flex items-center px-4 py-2 bg-brand-olive rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-brand-olive-dark">
            <svg class="h-4 w-4 me-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Entri Transaksi Baru
          </a>
          {{-- kalau mau export semua transaksi, pindahkan tombol PDF/Excel global ke sini,
               JANGAN taruh di dalam <thead>, dan pastikan variabel tanggal tersedia --}}
          {{-- <a href="{{ route('laporan.pdf', ['tanggal_awal' => $tanggal_awal, 'tanggal_akhir' => $tanggal_akhir]) }}" target="_blank" class="px-4 py-2 bg-red-600 text-white rounded-lg text-xs uppercase">PDF</a> --}}
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Invoice</th>
              <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
              <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Tgl Transaksi</th>
              <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Pembayaran</th>
              <th class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>

          <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($transaksis as $transaksi)
              <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                  <a href="{{ route('transaksi.show', $transaksi) }}" class="text-brand-olive font-semibold hover:underline">
                    {{ $transaksi->kode_invoice }}
                  </a>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                  {{ $transaksi->member->nama }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                  {{ \Carbon\Carbon::parse($transaksi->tgl)->format('d M Y') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                  {{ strtoupper($transaksi->status) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-gray-700">
                  {{ strtoupper($transaksi->dibayar) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex gap-2">
                    {{-- PDF per-invoice: preview di tab baru --}}
                    <a href="{{ route('transaksi.invoice', $transaksi) }}"
                       target="_blank"
                       class="inline-flex items-center px-3 py-1.5 rounded bg-red-600 text-white text-xs uppercase hover:bg-red-500">
                       PDF
                    </a>
                    {{-- optional: unduh langsung --}}
                    <a href="{{ route('transaksi.invoice.download', $transaksi) }}"
                       class="inline-flex items-center px-3 py-1.5 rounded bg-emerald-600 text-white text-xs uppercase hover:bg-emerald-500">
                       Unduh
                    </a>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada data transaksi.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</x-app-layout>
