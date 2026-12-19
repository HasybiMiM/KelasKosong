<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Pengecualian Jadwal</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if (session('ok'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
            <div class="p-3 rounded bg-red-100 text-red-800">{{ $errors->first() }}</div>
        @endif

        {{-- Form tambah --}}
        <div class="bg-white p-6 rounded shadow">
            <h3 class="font-semibold mb-4">Tandai kelas dibatalkan atau online</h3>

            <form method="POST" action="{{ route('admin.exceptions.store') }}"
                  class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
                @csrf

                <div class="md:col-span-2">
                    <label class="text-sm text-gray-600">Ruang</label>
                    <select name="room_id" class="w-full border rounded text-sm" required>
                        @foreach ($rooms as $r)
                            <option value="{{ $r->id }}" @selected(old('room_id') == $r->id)>
                                {{ $r->nama_ruang }} · {{ $r->gedung }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-sm text-gray-600">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}"
                           class="w-full border rounded text-sm" required>
                </div>

                <div>
                    <label class="text-sm text-gray-600">Mulai</label>
                    <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}"
                           class="w-full border rounded text-sm" required>
                </div>

                <div>
                    <label class="text-sm text-gray-600">Selesai</label>
                    <input type="time" name="jam_selesai" value="{{ old('jam_selesai') }}"
                           class="w-full border rounded text-sm" required>
                </div>

                <div>
                    <label class="text-sm text-gray-600">Jenis</label>
                    <select name="jenis" class="w-full border rounded text-sm">
                        <option value="dibatalkan">Dibatalkan</option>
                        <option value="online">Online</option>
                    </select>
                </div>

                <div class="md:col-span-6">
                    <button class="px-4 py-2 bg-gray-800 text-white rounded">Simpan</button>
                </div>
            </form>
        </div>

        {{-- Daftar --}}
        <div class="bg-white p-6 rounded shadow">
            <h3 class="font-semibold mb-4">Riwayat pengecualian
                <span class="text-sm font-normal text-gray-500">({{ $exceptions->count() }})</span>
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-gray-500 border-b">
                        <tr>
                            <th class="py-2">Tanggal</th><th>Ruang</th><th>Jam</th><th>Jenis</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($exceptions as $e)
                            <tr class="border-b">
                                <td class="py-2">{{ $e->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $e->room->nama_ruang }} · {{ $e->room->gedung }}</td>
                                <td>{{ substr($e->jam_mulai, 0, 5) }} - {{ substr($e->jam_selesai, 0, 5) }}</td>
                                <td>
                                    <span class="px-2 py-0.5 rounded text-xs
                                        {{ $e->jenis === 'dibatalkan' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ $e->jenis }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('admin.exceptions.destroy', $e) }}"
                                          onsubmit="return confirm('Hapus pengecualian ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-700 text-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-gray-400">Belum ada pengecualian.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>