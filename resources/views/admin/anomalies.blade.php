<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Peringatan Anomali</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">

        @if (session('ok'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
            <div class="p-3 rounded bg-red-100 text-red-800">{{ $errors->first() }}</div>
        @endif

        <p class="text-sm text-gray-500">
            Sistem hanya menandai kejanggalan. Keputusan akhir ada pada admin.
        </p>

        @forelse ($anomalies as $a)
            @php $s = $a->schedule; @endphp
            <div class="bg-white p-4 rounded shadow {{ $a->status === 'menunggu' ? 'border-l-4 border-amber-400' : 'opacity-70' }}">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <div class="font-medium">
                            {{ $s->room->nama_ruang }} · {{ $s->room->gedung }}
                            <span class="text-gray-500 font-normal">
                                · {{ $s->nama_hari }}, {{ substr($s->jam_mulai, 0, 5) }} - {{ substr($s->jam_selesai, 0, 5) }}
                            </span>
                        </div>
                        <div class="text-sm text-gray-600 mt-1">
                            <span class="px-2 py-0.5 rounded bg-amber-200 text-amber-900 text-xs">{{ $a->tipe }}</span>
                            {{ $a->pesan }}
                        </div>
                    </div>
                    <span class="text-xs px-2 py-1 rounded bg-gray-100 whitespace-nowrap">{{ $a->status }}</span>
                </div>

                @if ($a->status === 'menunggu')
                    <div class="mt-3 flex flex-wrap items-center gap-3">
                        {{-- Perbaiki --}}
                        <form method="POST" action="{{ route('admin.anomalies.fix', $s) }}" class="flex items-center gap-2">
                            @csrf @method('PATCH')
                            <input type="time" name="jam_mulai" value="{{ substr($s->jam_mulai, 0, 5) }}" class="border rounded text-sm">
                            <span>-</span>
                            <input type="time" name="jam_selesai" value="{{ substr($s->jam_selesai, 0, 5) }}" class="border rounded text-sm">
                            <button class="px-3 py-1 bg-teal-700 text-white rounded text-sm">Perbaiki</button>
                        </form>

                        {{-- Abaikan / Konfirmasi --}}
                        @foreach (['diabaikan' => 'Abaikan', 'dikonfirmasi' => 'Konfirmasi'] as $val => $label)
                            <form method="POST" action="{{ route('admin.anomalies.decide', $a) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="{{ $val }}">
                                <button class="px-3 py-1 border rounded text-sm">{{ $label }}</button>
                            </form>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white p-6 rounded shadow text-center text-gray-400">Tidak ada peringatan.</div>
        @endforelse
    </div>
</x-app-layout>