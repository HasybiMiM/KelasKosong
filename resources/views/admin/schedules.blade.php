@php
    $namaHari = [1=>'Senin',2=>'Selasa',3=>'Rabu',4=>'Kamis',5=>'Jumat',6=>'Sabtu',7=>'Minggu'];
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Kelola Jadwal</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if (session('ok'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
            <div class="p-3 rounded bg-red-100 text-red-800">{{ $errors->first() }}</div>
        @endif

        {{-- Tambah jadwal --}}
        <div class="bg-white p-6 rounded shadow">
            <h3 class="font-semibold mb-4">Tambah jadwal</h3>
            <form method="POST" action="{{ route('admin.schedules.store') }}"
                  class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
                @csrf
                <div class="md:col-span-2">
                    <label class="text-sm text-gray-600">Ruang</label>
                    <select name="room_id" class="w-full border rounded text-sm" required>
                        @foreach ($rooms as $r)
                            <option value="{{ $r->id }}">{{ $r->nama_ruang }} · {{ $r->gedung }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Hari</label>
                    <select name="hari" class="w-full border rounded text-sm">
                        @foreach ($namaHari as $n => $h)
                            <option value="{{ $n }}">{{ $h }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Mulai</label>
                    <input type="time" name="jam_mulai" class="w-full border rounded text-sm" required>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Selesai</label>
                    <input type="time" name="jam_selesai" class="w-full border rounded text-sm" required>
                </div>
                <div class="md:col-span-5">
                    <button class="px-4 py-2 bg-gray-800 text-white rounded">Tambah</button>
                </div>
            </form>
        </div>

        {{-- Daftar + filter --}}
        <div class="bg-white p-6 rounded shadow">
            <form method="GET" class="flex flex-wrap items-end gap-3 mb-4">
                <div>
                    <label class="text-sm text-gray-600">Ruang</label>
                    <select name="room_id" class="border rounded text-sm">
                        <option value="">Semua</option>
                        @foreach ($rooms as $r)
                            <option value="{{ $r->id }}" @selected(request('room_id') == $r->id)>
                                {{ $r->nama_ruang }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm text-gray-600">Hari</label>
                    <select name="hari" class="border rounded text-sm">
                        <option value="">Semua</option>
                        @foreach ($namaHari as $n => $h)
                            <option value="{{ $n }}" @selected(request('hari') == $n)>{{ $h }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="px-3 py-2 border rounded text-sm">Filter</button>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-gray-500 border-b">
                        <tr><th class="py-2">Ruang</th><th>Hari</th><th>Jam</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse ($schedules as $s)
                            <tr class="border-b">
                                <td class="py-2 font-medium">{{ $s->room->nama_ruang }}
                                    <span class="text-gray-400 font-normal">· {{ $s->room->gedung }}</span>
                                </td>

                                {{-- Form ubah (satu baris satu form) --}}
                                <td colspan="2">
                                    <form method="POST" action="{{ route('admin.schedules.update', $s) }}"
                                          class="flex items-center gap-2">
                                        @csrf @method('PATCH')
                                        <select name="hari" class="border rounded text-sm">
                                            @foreach ($namaHari as $n => $h)
                                                <option value="{{ $n }}" @selected($s->hari == $n)>{{ $h }}</option>
                                            @endforeach
                                        </select>
                                        <input type="time" name="jam_mulai" value="{{ substr($s->jam_mulai, 0, 5) }}"
                                               class="border rounded text-sm">
                                        <span>-</span>
                                        <input type="time" name="jam_selesai" value="{{ substr($s->jam_selesai, 0, 5) }}"
                                               class="border rounded text-sm">
                                        <button class="px-3 py-1 bg-teal-700 text-white rounded text-sm">Simpan</button>
                                    </form>
                                </td>

                                <td class="text-right">
                                    <form method="POST" action="{{ route('admin.schedules.destroy', $s) }}"
                                          onsubmit="return confirm('Hapus jadwal ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-700 text-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-6 text-center text-gray-400">Tidak ada jadwal.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $schedules->links() }}</div>
        </div>
    </div>
</x-app-layout>