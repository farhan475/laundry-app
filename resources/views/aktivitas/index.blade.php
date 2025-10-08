{{-- resources/views/aktivitas/index.blade.php --}}
<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-slate-800 leading-tight">Aktivitas</h2>
  </x-slot>

  <div class="bg-white rounded-2xl shadow">
    {{-- Filter --}}
    <form method="GET" class="p-4 grid grid-cols-1 md:grid-cols-6 gap-3 border-b">
      <select name="action" class="col-span-2 border rounded px-3 py-2">
        <option value="">Semua aksi</option>
        <option value="create" {{ ($validated['action'] ?? '')==='create' ? 'selected' : '' }}>Create</option>
        <option value="update" {{ ($validated['action'] ?? '')==='update' ? 'selected' : '' }}>Update</option>
        <option value="delete" {{ ($validated['action'] ?? '')==='delete' ? 'selected' : '' }}>Delete</option>
        <option value="custom" {{ ($validated['action'] ?? '')==='custom' ? 'selected' : '' }}>Custom</option>
      </select>

      <input type="text" name="q" value="{{ $validated['q'] ?? '' }}" placeholder="Cari message, IP, atau UA"
             class="col-span-3 border rounded px-3 py-2">

      <select name="per_page" class="border rounded px-3 py-2">
        @foreach([10,25,50,100] as $n)
          <option value="{{ $n }}" {{ (($validated['per_page'] ?? 10)==$n) ? 'selected' : '' }}>{{ $n }}/hal</option>
        @endforeach
      </select>

      <div class="md:col-span-6">
        <button class="mt-1 inline-flex items-center px-4 py-2 bg-brand-olive text-white rounded hover:bg-brand-olive-dark">
          Terapkan
        </button>
      </div>
    </form>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-gray-50">
          <tr class="text-left">
            <th class="px-4 py-3">Aksi</th>
            <th class="px-4 py-3">Message</th>
            <th class="px-4 py-3">IP</th>
            <th class="px-4 py-3">User Agent</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @forelse($logs as $log)
            @php
              $badgeMap = [
                'create' => 'bg-emerald-100 text-emerald-700',
                'update' => 'bg-amber-100 text-amber-700',
                'delete' => 'bg-rose-100 text-rose-700',
                'custom' => 'bg-slate-100 text-slate-700',
              ];
              $badge = $badgeMap[$log->action] ?? 'bg-slate-100 text-slate-700';
            @endphp
            <tr class="align-top">
              <td class="px-4 py-3">
                <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $badge }}">
                  {{ strtoupper($log->action) }}
                </span>
                <div class="text-[11px] text-gray-400 mt-1">{{ $log->created_at }}</div>
              </td>

              <td class="px-4 py-3 whitespace-pre-wrap text-slate-700">
                {{ $log->message ?? '-' }}
              </td>

              <td class="px-4 py-3 font-mono text-xs text-slate-700">
                {{ $log->ip ?? '-' }}
              </td>

              <td class="px-4 py-3">
                <div class="font-mono text-xs text-slate-700 truncate max-w-[520px]" title="{{ $log->user_agent }}">
                  {{ $log->user_agent ?? '-' }}
                </div>
                <button type="button" class="mt-1 text-[11px] underline text-brand-olive"
                        data-copy="{{ $log->user_agent }}">Salin UA</button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="px-4 py-6 text-gray-500">Belum ada aktivitas</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="px-4 py-3 border-t">
      {{ $logs->onEachSide(1)->links() }}
    </div>
  </div>

  {{-- copy to clipboard kecil --}}
  @push('scripts')
  <script>
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-copy]');
      if (!btn) return;
      const text = btn.getAttribute('data-copy') || '';
      navigator.clipboard?.writeText(text);
      btn.textContent = 'Disalin';
      setTimeout(() => btn.textContent = 'Salin UA', 1200);
    });
  </script>
  @endpush
</x-app-layout>
