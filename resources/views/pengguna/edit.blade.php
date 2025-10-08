<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-text leading-tight">
            {{ __('Edit Pengguna') }}
        </h2>
    </x-slot>

    <!-- Menggunakan desain "Focused Form Card" -->
    <form method="POST" action="{{ route('pengguna.update', $pengguna) }}">
        @csrf
        @method('PUT')
        
        <!-- Kartu Form Utama -->
        <div class="bg-white overflow-hidden rounded-xl border border-gray-200 shadow-sm">
            
            <!-- Header Kartu -->
            <div class="px-8 py-5 border-b border-gray-200 bg-gray-50 rounded-t-xl">
                <h3 class="text-lg font-semibold text-brand-text">Formulir Edit Pengguna</h3>
                <p class="mt-1 text-sm text-gray-600">
                    Ubah detail pengguna di bawah ini.
                </p>
            </div>

            <!-- Badan Kartu: Isi Form -->
            <div class="p-8">
                <!-- Grid untuk layout yang lebih rapi -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Lengkap -->
                    <div>
                        <label for="nama" class="block font-medium text-sm text-gray-700">Nama Lengkap</label>
                        <input id="nama" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50" type="text" name="nama" value="{{ old('nama', $pengguna->nama) }}" required autofocus />
                        @error('nama') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
                    </div>
                    <!-- Username -->
                    <div>
                        <label for="username" class="block font-medium text-sm text-gray-700">Username</label>
                        <input id="username" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50" type="text" name="username" value="{{ old('username', $pengguna->username) }}" required />
                        @error('username') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
                    </div>
                    <!-- Password -->
                    <div class="md:col-span-2">
                        <label for="password" class="block font-medium text-sm text-gray-700">Password Baru (Opsional)</label>
                        <input id="password" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50" type="password" name="password" />
                        <small class="text-gray-500">Kosongkan jika tidak ingin mengubah password.</small>
                        @error('password') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
                    </div>
                    <!-- Outlet -->
                    <div>
                        <label for="id_outlet" class="block font-medium text-sm text-gray-700">Outlet</label>
                        <select name="id_outlet" id="id_outlet" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50">
                            @foreach ($outlets as $outlet)
                                <option value="{{ $outlet->id }}" {{ old('id_outlet', $pengguna->id_outlet) == $outlet->id ? 'selected' : '' }}>
                                    {{ $outlet->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_outlet') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
                    </div>
                    <!-- Role -->
                    <div>
                        <label for="role" class="block font-medium text-sm text-gray-700">Role</label>
                        <select name="role" id="role" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-brand-olive focus:ring focus:ring-brand-olive focus:ring-opacity-50">
                            <option value="admin" {{ old('role', $pengguna->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="kasir" {{ old('role', $pengguna->role) == 'kasir' ? 'selected' : '' }}>Kasir</option>
                            <option value="owner" {{ old('role', $pengguna->role) == 'owner' ? 'selected' : '' }}>Owner</option>
                        </select>
                        @error('role') <p class="text-sm text-red-600 mt-2">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Footer Aksi Kartu -->
            <div class="flex items-center justify-end gap-x-6 bg-gray-50 px-8 py-4 border-t border-gray-200 rounded-b-xl">
                <a href="{{ route('pengguna.index') }}" class="text-sm font-semibold text-gray-600 hover:text-gray-900">Batal</a>
                <button type="submit"
                    class="rounded-lg bg-brand-olive px-6 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-olive-dark focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-olive">
                    Update Pengguna
                </button>
            </div>
        </div>
    </form>
</x-app-layout>