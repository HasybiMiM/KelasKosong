<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Dashboard</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- Kartu ringkasan --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded shadow">
                <div class="text-sm text-gray-500">Ruang kosong sekarang</div>
                <div class="text-3xl font-bold text-teal-700">{{ $stat['kosong'] }}
                    <span class="text-base font-normal text-gray-400">/ {{ $stat['total_ruang'] }}</span>
                </div>
            </div>

            <a href="{{ route('admin.anomalies') }}" class="bg-white p-4 rounded shadow block">
                <div class="text-sm text-gray-500">Peringatan menunggu</div>
                <div class="text-3xl font-bold {{ $stat['anomali'] ? 'text-amber-600' : 'text-gray-800' }}">
                    {{ $stat['anomali'] }}
                </div>
            </a>

            <a href="{{ route('admin.upload') }}" class="bg-white p-4 rounded shadow block">
                <div class="text-sm text-gray-500">Jadwal belum disetujui</div>
                <div class="text-3xl font-bold text-gray-800">{{ $stat['belum_disetujui'] }}</div>
            </a>

            <a href="{{ route('admin.exceptions') }}" class="bg-white p-4 rounded shadow block">
                <div class="text-sm text-gray-500">Pengecualian hari ini</div>
                <div class="text-3xl font-bold text-gray-800">{{ $stat['pengecualian'] }}</div>
            </a>
        </div>

        {{-- Status ruang sekarang --}}
        <div class="bg-white p-6 rounded shadow">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold">Status ruang sekarang</h3>
                <span class="text-sm text-gray-500">Diperbarui {{ now()->format('H.i') }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-gray-500 border-b">
                        <tr><th class="py-2">Ruang</th><th>Gedung</th><th>Lantai</th><th>Status</th><th>Kosong sampai</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($status as $row)
                            <tr class="border-b">
                                <td class="py-2 font-medium">{{ $row['room']->nama_ruang }}</td>
                                <td>{{ $row['room']->gedung }}</td>
                                <td>{{ $row['room']->lantai }}</td>
                                <td>
                                    <span class="px-2 py-0.5 rounded text-xs
                                        {{ $row['status'] === 'Kosong' ? 'bg-teal-100 text-teal-800' : 'bg-gray-200 text-gray-700' }}">
                                        {{ $row['status'] }}
                                    </span>
                                </td>
                                <td>{{ $row['kosong_sampai'] ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-gray-400">Belum ada ruang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>