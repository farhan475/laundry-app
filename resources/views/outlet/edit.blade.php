<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-text leading-tight">
            {{ __('Edit Outlet') }}
        </h2>
    </x-slot>

    <!-- Menggunakan desain "Focused Form Card" -->
    <form method="POST" action="{{ route('outlet.update', $outlet) }}">
        @csrf
        @method('PUT')
        
        <!-- Kartu Form Utama -->
        <div class="bg-white overflow-hidden rounded-xl border border-gray-200 shadow-sm">
            
            <!-- Header Kartu -->
            <div class="px-8 py-5 border-b border-gray-200 bg-gray-50 rounded-t-xl">
                <h3 class="text-lg font-semibold text-brand-text">Formulir Edit Outlet</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Ubah detail outlet di bawah ini.
                </p>
            </div>

            <!-- Badan Kartu: Isi Form -->
            <div class="p-8 space-y-6">
                <!-- Nama Outlet -->
                <div>
                    <label for="nama" class="block font-medium text-sm text-gray-700">Nama Outlet</label>
                    <input id="nama" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50" type="text"
                        name="nama" value="{{ old('nama', $outlet->nama) }}" required autofocus />
                    @error('nama') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
                </div>

                <!-- Alamat -->
                <div>
                    <label for="alamat" class="block font-medium text-sm text-gray-700">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="4"
                        class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50">{{ old('alamat', $outlet->alamat) }}</textarea>
                    @error('alamat') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
                </div>

                <!-- Telepon -->
                <div>
                    <label for="tlp" class="block font-medium text-sm text-gray-700">Nomor Telepon</label>
                    <input id="tlp" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50" type="text"
                        name="tlp" value="{{ old('tlp', $outlet->tlp) }}" required />
                    @error('tlp') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Footer Aksi Kartu -->
            <div class="flex items-center justify-end gap-x-6 bg-gray-50 px-8 py-4 border-t border-gray-200 rounded-b-xl">
                <a href="{{ route('outlet.index') }}" class="text-sm font-semibold text-gray-600 hover:text-gray-900">Batal</a>
                <button type="submit"
                    class="rounded-lg bg-brand-olive px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-olive-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-olive">
                    Update Outlet
                </button>
            </div>
        </div>
    </form>
</x-app-layout>