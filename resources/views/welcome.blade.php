<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Kelas Kosong · UIN Sunan Gunung Djati Bandung</title>
    <meta name="description" content="Cek ruang kelas kosong di kampus tanpa keliling dari kelas ke kelas.">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0f766e">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-slate-800">

    {{-- Navbar --}}
    <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-teal-800">
                <span class="w-8 h-8 rounded-lg bg-teal-700 text-white grid place-items-center text-sm">CK</span>
                Cek Kelas Kosong
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm text-slate-600">
                <a href="#fitur" class="hover:text-teal-700">Fitur</a>
                <a href="#cara-kerja" class="hover:text-teal-700">Cara kerja</a>
                <a href="#faq" class="hover:text-teal-700">FAQ</a>
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('dashboard') : route('student.rooms') }}"
                       class="px-4 py-2 rounded-lg bg-teal-700 text-white text-sm font-medium hover:bg-teal-600">
                        Buka aplikasi
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 text-sm text-slate-700 hover:text-teal-700">Masuk</a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 rounded-lg bg-teal-700 text-white text-sm font-medium hover:bg-teal-600">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Hero --}}
    <section class="bg-gradient-to-b from-teal-50 to-white">
        <div class="max-w-6xl mx-auto px-4 py-16 md:py-24 grid md:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-teal-100 text-teal-800 text-xs font-semibold">
                    Untuk mahasiswa UIN Sunan Gunung Djati Bandung
                </span>
                <h1 class="mt-4 text-4xl md:text-5xl font-bold leading-tight text-slate-900">
                    Cari ruang kosong,<br>
                    <span class="text-teal-700">tanpa keliling kampus.</span>
                </h1>
                <p class="mt-4 text-lg text-slate-600">
                    Lihat ruang kelas yang sedang kosong dan sampai jam berapa, untuk kerja kelompok,
                    belajar bersama, atau rapat organisasi.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('dashboard') : route('student.rooms') }}"
                           class="px-6 py-3 rounded-lg bg-teal-700 text-white font-medium hover:bg-teal-600">
                            Lihat ruang kosong
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="px-6 py-3 rounded-lg bg-teal-700 text-white font-medium hover:bg-teal-600">
                            Mulai sekarang
                        </a>
                        <a href="{{ route('login') }}"
                           class="px-6 py-3 rounded-lg border border-slate-300 font-medium hover:border-teal-600 hover:text-teal-700">
                            Sudah punya akun
                        </a>
                    @endauth
                </div>

                <p class="mt-4 text-sm text-slate-500">Gratis. Tanpa NIM, cukup email.</p>
            </div>

            {{-- Pratinjau langsung --}}
            <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs uppercase tracking-wide text-slate-400">Sekarang</div>
                        <div class="text-4xl font-bold text-teal-700">
                            {{ $ringkas['kosong'] }}
                            <span class="text-base font-normal text-slate-400">/ {{ $ringkas['total'] }} ruang kosong</span>
                        </div>
                    </div>
                    <span class="text-xs text-slate-400">Diperbarui {{ now()->format('H.i') }}</span>
                </div>

                <div class="mt-4 space-y-2">
                    @forelse ($ringkas['contoh'] as $c)
                        <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2">
                            <div>
                                <div class="font-semibold text-sm">{{ $c['ruang'] }}
                                    <span class="font-normal text-slate-400">· Lt. {{ $c['lantai'] }}</span>
                                </div>
                                <div class="text-xs text-slate-500">Kosong sampai {{ $c['kosong_sampai'] }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded bg-teal-100 text-teal-800 text-xs font-semibold">KOSONG</span>
                        </div>
                    @empty
                        <div class="rounded-lg bg-slate-50 px-3 py-6 text-center text-sm text-slate-400">
                            Belum ada ruang kosong saat ini.
                        </div>
                    @endforelse
                </div>

                <p class="mt-3 text-xs text-slate-400">
                    Status berdasarkan jadwal resmi. Waktu kosong adalah perkiraan.
                </p>
            </div>
        </div>
    </section>

    {{-- Masalah --}}
    <section class="max-w-6xl mx-auto px-4 py-16">
        <div class="grid sm:grid-cols-3 gap-6 text-center">
            <div>
                <div class="text-4xl font-bold text-teal-700">100%</div>
                <p class="mt-1 text-slate-600">responden pernah butuh ruang kosong di luar jadwal kuliah</p>
            </div>
            <div>
                <div class="text-4xl font-bold text-teal-700">87,1%</div>
                <p class="mt-1 text-slate-600">pernah kesulitan mencarinya</p>
            </div>
            <div>
                <div class="text-4xl font-bold text-teal-700">87,1%</div>
                <p class="mt-1 text-slate-600">setuju sistem digital untuk cek ruang kosong dibutuhkan</p>
            </div>
        </div>
        <p class="mt-4 text-center text-xs text-slate-400">Survei daring 31 mahasiswa, Kelompok 2 Computational Thinking.</p>
    </section>

    {{-- Fitur --}}
    <section id="fitur" class="bg-slate-50 py-16">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center">Yang kamu dapat</h2>
            <div class="mt-10 grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['Status jelas', 'Setiap ruang berlabel KOSONG atau DIGUNAKAN, lengkap dengan lantai dan jam.'],
                    ['Kosong sampai jam berapa', 'Bukan hanya kosong sekarang. Kamu tahu sampai jam berapa ruang aman dipakai.'],
                    ['Ruang favorit', 'Pilih gedung dan ruang favorit. Ruang pilihanmu selalu tampil paling atas.'],
                    ['Data diperiksa admin', 'Jadwal yang janggal ditandai sistem, lalu diputuskan admin sebelum tampil.'],
                ] as [$judul, $isi])
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100">
                        <div class="w-10 h-10 rounded-lg bg-teal-100 text-teal-700 grid place-items-center font-bold">✓</div>
                        <h3 class="mt-3 font-semibold">{{ $judul }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ $isi }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cara kerja --}}
    <section id="cara-kerja" class="max-w-6xl mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-center">Cara kerja</h2>
        <div class="mt-10 grid md:grid-cols-3 gap-8">
            @foreach ([
                ['1', 'Daftar dan pilih gedung', 'Buat akun dengan email, lalu pilih gedung dan ruang favoritmu.'],
                ['2', 'Lihat ruang kosong', 'Daftar ruang diurutkan: favorit dulu, lalu yang kosong paling lama.'],
                ['3', 'Pakai sesuai caramu', 'Buka lewat browser, atau tambahkan ke layar utama sebagai web app.'],
            ] as [$no, $judul, $isi])
                <div class="text-center">
                    <div class="mx-auto w-12 h-12 rounded-full bg-teal-700 text-white grid place-items-center text-lg font-bold">{{ $no }}</div>
                    <h3 class="mt-4 font-semibold">{{ $judul }}</h3>
                    <p class="mt-1 text-sm text-slate-600">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="bg-slate-50 py-16">
        <div class="max-w-3xl mx-auto px-4" x-data="{ buka: 0 }">
            <h2 class="text-3xl font-bold text-center">Pertanyaan umum</h2>
            <div class="mt-8 space-y-3">
                @foreach ([
                    ['Apakah status ruang selalu akurat?', 'Status dihitung dari jadwal resmi dan pengecualian yang dicatat admin. Kegiatan dadakan yang tidak dicatat tidak terdeteksi, jadi waktu kosong ditampilkan sebagai perkiraan.'],
                    ['Data apa yang disimpan?', 'Hanya email, gedung dan ruang favorit, serta pilihan tampilan. Tidak ada riwayat perilaku.'],
                    ['Bisa untuk memesan ruang?', 'Belum. Sistem ini hanya menampilkan ketersediaan, bukan peminjaman atau reservasi.'],
                    ['Ruang apa saja yang tercakup?', 'Saat ini satu gedung percontohan (Gedung Fakultas Sains dan Teknologi), hanya ruang kelas.'],
                ] as $i => [$q, $a])
                    <div class="bg-white rounded-lg border border-slate-200">
                        <button type="button" @click="buka = buka === {{ $i }} ? null : {{ $i }}"
                                class="w-full flex items-center justify-between px-4 py-3 text-left font-medium">
                            {{ $q }}
                            <span class="text-teal-700" x-text="buka === {{ $i }} ? '−' : '+'"></span>
                        </button>
                        <div x-show="buka === {{ $i }}" x-cloak class="px-4 pb-4 text-sm text-slate-600">{{ $a }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-teal-700">
        <div class="max-w-4xl mx-auto px-4 py-14 text-center text-white">
            <h2 class="text-3xl font-bold">Butuh ruang untuk belajar sekarang?</h2>
            <p class="mt-2 text-teal-100">Cek dalam hitungan detik.</p>
            <a href="{{ auth()->check() ? route('student.rooms') : route('register') }}"
               class="mt-6 inline-block px-6 py-3 rounded-lg bg-white text-teal-800 font-semibold hover:bg-teal-50">
                {{ auth()->check() ? 'Lihat ruang kosong' : 'Daftar gratis' }}
            </a>
        </div>
    </section>

    <footer class="py-8 text-center text-sm text-slate-500">
        <p>Cek Kelas Kosong · Proyek Computational Thinking, Kelompok 2 Kelas B</p>
        <p>Prodi Teknik Informatika, UIN Sunan Gunung Djati Bandung · 2026</p>
    </footer>
</body>
</html>