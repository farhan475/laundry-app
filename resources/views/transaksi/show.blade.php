<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-text leading-tight">
            Detail Transaksi: {{ $transaksi->kode_invoice }}
        </h2>
    </x-slot>

    <div class="bg-white overflow-hidden rounded-xl border border-gray-200 shadow-sm">
        <div class="p-6 md:p-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-400 text-green-700 rounded-lg">{{ session('success') }}</div>
            @endif

            <!-- Informasi Pelanggan dan Transaksi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4 mb-8 pb-8 border-b border-gray-200">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Pelanggan</dt>
                    <dd class="mt-1 text-md text-brand-text font-semibold">{{ $transaksi->member->nama }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Tanggal Transaksi</dt>
                    <dd class="mt-1 text-md text-brand-text">{{ \Carbon\Carbon::parse($transaksi->tgl)->isoFormat('dddd, D MMMM YYYY') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status Cucian</dt>
                    <dd class="mt-1 text-md text-brand-text font-bold uppercase">{{ $transaksi->status }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Status Pembayaran</dt>
                    <dd class="mt-1 text-md text-brand-text font-bold uppercase">{{ $transaksi->dibayar }}</dd>
                </div>
            </div>

            <!-- Detail Item Paket -->
            <h3 class="text-lg font-semibold text-brand-text mb-4">Item Cucian</h3>
            <table class="min-w-full text-sm mb-8">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Paket</th>
                        <th scope="col" class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                        <th scope="col" class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($transaksi->detail_transaksis as $detail)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-brand-text">{{ $detail->paket->nama_paket }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $detail->qty }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $detail->keterangan ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Form Update Status -->
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                <form action="{{ route('transaksi.updateStatus', $transaksi) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="flex items-end gap-4">
                        <div class="flex-grow">
                            <label for="status" class="block font-medium text-sm text-gray-700">Ubah Status Transaksi</label>
                            <select name="status" id="status" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50">
                                <option value="baru" @if($transaksi->status == 'baru') selected @endif>Baru</option>
                                <option value="proses" @if($transaksi->status == 'proses') selected @endif>Proses</option>
                                <option value="selesai" @if($transaksi->status == 'selesai') selected @endif>Selesai</option>
                                <option value="diambil" @if($transaksi->status == 'diambil') selected @endif>Diambil</option>
                            </select>
                        </div>
                        <button type="submit" class="rounded-lg bg-brand-olive px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-olive-dark">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>