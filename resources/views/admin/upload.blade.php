<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Unggah Jadwal</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if (session('ok'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
            <div class="p-3 rounded bg-red-100 text-red-800">{{ $errors->first() }}</div>
        @endif

        {{-- Form unggah (AI-1) --}}
        <div class="bg-white p-6 rounded shadow">
            <form method="POST" action="{{ route('admin.upload.store') }}" enctype="multipart/form-data"
                  class="flex items-center gap-4">
                @csrf
                <input type="file" name="file" accept=".xlsx,.csv" required>
                <button class="px-4 py-2 bg-teal-700 text-white rounded">Unggah</button>
            </form>
            <p class="text-sm text-gray-500 mt-2">
                Format: .xlsx atau .csv. Kolom: ruang, gedung, lantai, hari, jam_mulai, jam_selesai.
            </p>
        </div>

        {{-- Pratinjau hasil strukturisasi --}}
        <div class="bg-white p-6 rounded shadow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold">Pratinjau Hasil Struktur Jadwal
                    <span class="text-sm font-normal text-gray-500">({{ $pending->count() }} baris menunggu persetujuan)</span>
                </h3>

                @if ($pending->count())
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('admin.discard') }}"
                              onsubmit="return confirm('Buang semua jadwal yang belum disetujui?')">
                            @csrf @method('DELETE')
                            <button class="px-3 py-2 border rounded text-red-700">Buang</button>
                        </form>
                        <form method="POST" action="{{ route('admin.approve') }}">
                            @csrf
                            <button class="px-3 py-2 bg-teal-700 text-white rounded">Setujui dan Simpan</button>
                        </form>
                    </div>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-gray-500 border-b">
                        <tr>
                            <th class="py-2">Ruang</th><th>Gedung</th><th>Lantai</th>
                            <th>Hari</th><th>Jam</th><th>Peringatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pending as $s)
                            <tr class="border-b {{ $s->anomalies->isNotEmpty() ? 'bg-amber-50' : '' }}">
                                <td class="py-2 font-medium">{{ $s->room->nama_ruang }}</td>
                                <td>{{ $s->room->gedung }}</td>
                                <td>{{ $s->room->lantai }}</td>
                                <td>{{ $s->nama_hari }}</td>
                                <td>{{ substr($s->jam_mulai, 0, 5) }} - {{ substr($s->jam_selesai, 0, 5) }}</td>
                                <td>
                                    @foreach ($s->anomalies as $a)
                                        <span class="px-2 py-0.5 rounded bg-amber-200 text-amber-900 text-xs">
                                            {{ $a->tipe }}
                                        </span>
                                    @endforeach
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-gray-400">
                                Belum ada jadwal yang menunggu. Unggah file dulu.
                            </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>