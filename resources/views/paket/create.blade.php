<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-text leading-tight">
            {{ __('Tambah Paket Baru') }}
        </h2>
    </x-slot>

    <!-- Menggunakan desain "Focused Form Card" -->
    <form method="POST" action="{{ route('paket.store') }}">
        @csrf

        <!-- Kartu Form Utama -->
        <div class="bg-white overflow-hidden rounded-xl border border-gray-200 shadow-sm">

            <!-- Header Kartu -->
            <div class="px-8 py-5 border-b border-gray-200 bg-gray-50 rounded-t-xl">
                <h3 class="text-lg font-semibold text-brand-text">Formulir Paket Baru</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Isi detail di bawah ini untuk mendaftarkan paket laundry baru.
                </p>
            </div>

            <!-- Badan Kartu: Isi Form -->
            <div class="p-8">
                <!-- Grid untuk layout yang lebih rapi -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Outlet -->
                    <div>
                        <label for="id_outlet" class="block font-medium text-sm text-gray-700">Pilih Outlet</label>
                        <select name="id_outlet" id="id_outlet"
                            class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50">
                            @foreach ($outlets as $outlet)
                                <option value="{{ $outlet->id }}">{{ $outlet->nama }}</option>
                            @endforeach
                        </select>
                        @error('id_outlet') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
                    </div>

                    <!-- Jenis Paket -->
                    <div>
                        <label for="jenis" class="block font-medium text-sm text-gray-700">Jenis Paket</label>
                        <select name="jenis" id="jenis"
                            class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50">
                            <option value="kiloan">Kiloan</option>
                            <option value="selimut">Selimut</option>
                            <option value="bed_cover">Bed Cover</option>
                            <option value="kaos">Kaos</option>
                            <option value="lain">Lainnya</option>
                        </select>
                        @error('jenis') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
                    </div>

                    <!-- Nama Paket -->
                    <div class="md:col-span-2">
                        <label for="nama_paket" class="block font-medium text-sm text-gray-700">Nama Paket</label>
                        <input id="nama_paket"
                            class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50"
                            type="text" name="nama_paket" value="{{ old('nama_paket') }}" required />
                        @error('nama_paket') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
                    </div>

                    <!-- Harga -->
                    <div>
                        <label for="harga" class="block font-medium text-sm text-gray-700">Harga</label>
                        <input id="harga"
                            class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50"
                            type="number" name="harga" value="{{ old('harga') }}" required />
                        @error('harga') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Footer Aksi Kartu -->
            <div
                class="flex items-center justify-end gap-x-6 bg-gray-50 px-8 py-4 border-t border-gray-200 rounded-b-xl">
                <a href="{{ route('paket.index') }}"
                    class="text-sm font-semibold text-gray-600 hover:text-gray-900">Batal</a>
                <button type="submit"
                    class="rounded-lg bg-brand-olive px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-olive-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-olive">
                    Simpan Paket
                </button>
            </div>
        </div>
    </form>
</x-app-layout>