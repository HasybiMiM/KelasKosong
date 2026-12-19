<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Ruang Kosong · {{ $user->gedung_favorit }}</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">

        @if (session('ok'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>
        @endif

        {{-- Ringkasan --}}
        <div class="bg-white p-5 rounded shadow flex items-center justify-between">
            <div>
                <div class="text-4xl font-bold text-teal-700">{{ $kosong }}
                    <span class="text-base font-normal text-gray-500">ruang kosong</span>
                </div>
                <div class="text-sm text-gray-500">dari total {{ $daftar->count() }} ruang</div>
            </div>
            <div class="text-right text-sm text-gray-500">
                <div>Diperbarui {{ $now->format('H.i') }}</div>
                <a href="{{ request()->fullUrl() }}" class="text-teal-700 font-medium">Segarkan</a>
            </div>
        </div>

        {{-- Petunjuk sesuai mode --}}
        @if ($user->mode === 'pwa')
            <div class="p-3 rounded bg-blue-50 text-blue-800 text-sm">
                Mode web app: buka menu browser lalu pilih <b>Tambahkan ke layar utama</b>.
            </div>
        @elseif ($user->mode === 'widget')
            <div class="p-3 rounded bg-blue-50 text-blue-800 text-sm">
                Mode widget: pasang aplikasi Android Cek Kelas Kosong, lalu login dengan akun ini.
            </div>
        @endif

        <div x-data="{ prompt: null }"
            x-init="window.addEventListener('beforeinstallprompt', e => { e.preventDefault(); prompt = e })"
            x-show="prompt" x-cloak class="p-3 rounded bg-teal-50 text-teal-800 text-sm flex items-center justify-between">
            <span>Pasang sebagai aplikasi di layar utama.</span>
            <button type="button" class="px-3 py-1 bg-teal-700 text-white rounded"
                    @click="prompt.prompt(); prompt = null">Pasang</button>
        </div>

        {{-- Daftar ruang --}}
        {{-- Daftar ruang --}}
        @forelse ($daftar as $d)
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100 flex items-center justify-between
                        border-l-4 {{ $d['status'] === 'Kosong' ? 'border-l-teal-500' : 'border-l-slate-300' }}">
                <div>
                    <div class="font-semibold">
                        @if ($d['favorit']) <span class="text-amber-500">★</span> @endif
                        {{ $d['room']->nama_ruang }}
                        <span class="text-slate-400 font-normal text-sm">· Lantai {{ $d['room']->lantai }}</span>
                    </div>

                    @if ($d['status'] === 'Kosong')
                        <div class="text-sm text-slate-600 mt-0.5">
                            Kosong sampai <b>{{ $d['kosong_sampai'] }}</b>
                            <span class="ml-1 px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 text-xs">Perkiraan</span>
                        </div>
                        @if (($d['perkiraan']['sering_batal'] ?? 0) >= 30)
                            <div class="text-xs text-amber-700 mt-0.5">{{ $d['perkiraan']['keterangan'] }}</div>
                        @endif
                    @else
                        <div class="text-sm text-slate-500 mt-0.5">Sedang digunakan</div>
                    @endif
                </div>

                <x-status-badge :status="$d['status']" />
            </div>
        @empty
            <div class="bg-white p-6 rounded shadow text-center text-gray-400">
                Belum ada ruang di gedung ini.
            </div>
        @endforelse

        <p class="text-xs text-gray-400 text-center">
            Status berdasarkan jadwal resmi. Kegiatan dadakan yang tidak dicatat admin tidak terdeteksi.
        </p>

        <p class="text-xs text-gray-400 text-center">
            Status berdasarkan jadwal resmi. Kegiatan dadakan yang tidak dicatat admin tidak terdeteksi.
        </p>
    </div>
</x-app-layout>