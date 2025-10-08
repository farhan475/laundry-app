<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-text leading-tight">
            {{ __('Manajemen Pengguna') }}
        </h2>
    </x-slot>

    <!-- Menggunakan layout kartu full-width yang konsisten -->
    <div class="bg-white overflow-hidden rounded-xl border border-gray-200">
        <div class="p-6">

            <!-- Notifikasi -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-400 text-green-700 rounded-lg" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-400 text-red-700 rounded-lg" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-brand-text">Daftar Pengguna</h3>
                <a href="{{ route('pengguna.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-brand-olive border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-brand-olive-dark transition-transform transform hover:-translate-y-0.5">
                    <svg class="h-4 w-4 me-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Pengguna
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th scope="col"
                                class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Username
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Outlet
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Role</th>
                            <th scope="col"
                                class="px-6 py-3 text-center font-medium text-gray-500 uppercase tracking-wider">Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap font-medium text-brand-text">{{ $user->nama }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $user->username }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $user->outlet->nama }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ strtoupper($user->role) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center space-x-2">
                                    <a href="{{ route('pengguna.edit', $user) }}"
                                        class="inline-flex items-center rounded-md bg-gray-700 px-3 py-2 text-xs font-medium text-white hover:bg-gray-600">
                                        <svg class="h-3 w-3 me-1.5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                        </svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('pengguna.destroy', $user) }}" method="POST"
                                        class="inline-block delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-xs font-medium text-white hover:bg-red-500">
                                            <svg class="h-3 w-3 me-1.5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.134-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.067-2.09 1.02-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                    Belum ada data pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Script untuk konfirmasi hapus dengan SweetAlert -->
    @push('scripts')
        <script>
            const deleteForms = document.querySelectorAll('.delete-form');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: "Data pengguna yang dihapus tidak dapat dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, hapus!',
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