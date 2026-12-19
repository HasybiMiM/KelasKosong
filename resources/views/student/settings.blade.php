<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Personalisasi</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">

        @if (session('ok'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('settings.update') }}"
              x-data="{ gedung: @js(old('gedung_favorit', $user->gedung_favorit ?? '')) }"
              class="bg-white p-6 rounded shadow space-y-6">
            @csrf @method('PATCH')

            {{-- Gedung --}}
            <div>
                <label class="font-semibold block mb-1">Gedung</label>
                <select name="gedung_favorit" x-model="gedung" class="w-full border rounded" required>
                    <option value="">Pilih gedung</option>
                    @foreach ($gedungList as $g)
                        <option value="{{ $g }}">{{ $g }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Ruang favorit (hanya ruang di gedung terpilih) --}}
            <div>
                <label class="font-semibold block mb-1">Ruang favorit</label>
                <p class="text-sm text-gray-500 mb-2">Ruang favorit tampil paling atas.</p>
                <p x-show="!gedung" class="text-sm text-gray-400">Pilih gedung dulu.</p>

                @php $dipilih = old('ruang_favorit', $user->ruang_favorit ?? []); @endphp
                @foreach ($rooms as $r)
                    <label x-show="gedung === @js($r->gedung)"
                           class="flex items-center gap-3 p-2 border-b">
                        <input type="checkbox" name="ruang_favorit[]" value="{{ $r->id }}"
                               @checked(in_array($r->id, $dipilih))>
                        <span>{{ $r->nama_ruang }}
                            <span class="text-gray-400 text-sm">· Lantai {{ $r->lantai }}</span>
                        </span>
                    </label>
                @endforeach
            </div>

            {{-- Mode --}}
            <div>
                <label class="font-semibold block mb-2">Cara saya memakai sistem ini</label>
                @foreach (['web' => 'Web (buka lewat browser)', 'pwa' => 'Web app (ditambahkan ke layar utama)', 'widget' => 'Widget Android'] as $val => $label)
                    <label class="flex items-center gap-3 py-1">
                        <input type="radio" name="mode" value="{{ $val }}"
                               @checked(old('mode', $user->mode ?? 'web') === $val)>
                        {{ $label }}
                    </label>
                @endforeach
            </div>

            <p class="text-sm text-gray-500">
                Yang disimpan hanya gedung, ruang favorit, dan mode. Tidak ada riwayat perilaku.
            </p>

            <button class="px-4 py-2 bg-gray-800 text-white rounded">Simpan</button>
        </form>
    </div>
</x-app-layout>