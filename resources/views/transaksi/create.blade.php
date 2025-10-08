<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-text leading-tight">
            {{ __('Entri Transaksi Baru') }}
        </h2>
    </x-slot>

    <form method="POST" action="{{ route('transaksi.store') }}">
        @csrf
        <div class="bg-white overflow-hidden rounded-xl border border-gray-200 shadow-sm">
            
            <div class="px-8 py-5 border-b border-gray-200 bg-gray-50 rounded-t-xl">
                <h3 class="text-lg font-semibold text-brand-text">Formulir Transaksi Baru</h3>
                <p class="mt-1 text-sm text-gray-600">Lengkapi detail di bawah untuk membuat transaksi baru.</p>
            </div>

            <div class="p-8 space-y-8">
                <!-- Data Pelanggan & Tanggal -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="id_member" class="block font-medium text-sm text-gray-700">Pelanggan</label>
                        <select name="id_member" id="id_member" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50">
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}">{{ $member->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="batas_waktu" class="block font-medium text-sm text-gray-700">Batas Waktu Pengambilan</label>
                        <input id="batas_waktu" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50" type="date" name="batas_waktu" required />
                    </div>
                </div>

                <!-- Item Paket -->
                <div class="border-t border-gray-200 pt-8">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-md font-semibold text-brand-text">Detail Paket Cucian</h3>
                        <button type="button" id="add-paket" class="inline-flex items-center px-4 py-2 bg-brand-olive border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-brand-olive-dark">Tambah Paket</button>
                    </div>
                    <div id="paket-container" class="space-y-4">
                        <!-- Baris paket akan ditambahkan di sini oleh JavaScript -->
                    </div>
                </div>
                
                <!-- Biaya Tambahan -->
                <div class="border-t border-gray-200 pt-8">
                    <h3 class="text-md font-semibold text-brand-text mb-4">Biaya & Diskon</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="biaya_tambahan" class="block font-medium text-sm text-gray-700">Biaya Tambahan</label>
                            <input id="biaya_tambahan" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50" type="number" name="biaya_tambahan" value="0" />
                        </div>
                        <div>
                            <label for="diskon" class="block font-medium text-sm text-gray-700">Diskon (%)</label>
                            <input id="diskon" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50" type="number" name="diskon" value="0" />
                        </div>
                        <div>
                            <label for="pajak" class="block font-medium text-sm text-gray-700">Pajak (%)</label>
                            <input id="pajak" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50" type="number" name="pajak" value="0" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-x-6 bg-gray-50 px-8 py-4 border-t border-gray-200 rounded-b-xl">
                <a href="{{ route('transaksi.index') }}" class="text-sm font-semibold text-gray-600 hover:text-gray-900">Batal</a>
                <button type="submit" class="rounded-lg bg-brand-olive px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-olive-dark">Simpan Transaksi</button>
            </div>
        </div>
    </form>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const container = document.getElementById('paket-container');
                const addButton = document.getElementById('add-paket');
                let paketIndex = 0;

                const addPaketRow = () => {
                    const newRow = document.createElement('div');
                    newRow.classList.add('grid', 'grid-cols-12', 'gap-4', 'items-center');
                    // [DESAIN BARU] Menggunakan kelas CSS yang sama untuk input
                    newRow.innerHTML = `
                        <div class="col-span-12 md:col-span-5">
                            <select name="pakets[${paketIndex}][id]" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50">
                                @foreach ($pakets as $paket)
                                    <option value="{{ $paket->id }}">{{ $paket->nama_paket }} (Rp {{ number_format($paket->harga) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-4 md:col-span-2">
                            <input type="number" name="pakets[${paketIndex}][qty]" placeholder="Qty" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50" min="1" value="1">
                        </div>
                        <div class="col-span-6 md:col-span-4">
                            <input type="text" name="pakets[${paketIndex}][keterangan]" placeholder="Keterangan (opsional)" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50">
                        </div>
                        <div class="col-span-2 md:col-span-1 text-right">
                            <button type="button" class="remove-paket inline-flex items-center justify-center h-8 w-8 rounded-full bg-red-100 text-red-600 hover:bg-red-200">&times;</button>
                        </div>
                    `;
                    container.appendChild(newRow);
                    paketIndex++;
                };

                addButton.addEventListener('click', addPaketRow);
                container.addEventListener('click', function (e) {
                    if (e.target.classList.contains('remove-paket')) {
                        e.target.closest('.grid').remove();
                    }
                });
                addPaketRow(); // Tambah satu baris saat halaman dimuat
            });
        </script>
    @endpush
</x-app-layout>