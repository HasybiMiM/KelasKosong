<?php

namespace App\Services;

use App\Models\Room;
use App\Models\Schedule;
use App\Models\ScheduleException;
use Carbon\Carbon;

class ForecastService
{
    /**
     * Perkiraan dari riwayat: seberapa sering kelas di ruang & hari ini
     * dibatalkan/online. Ditampilkan sebagai perkiraan, bukan kepastian.
     */
    public function peluang(Room $room, Carbon $now): ?array
    {
        $hari = $now->dayOfWeekIso;

        $jadwalHariIni = Schedule::where('room_id', $room->id)
            ->where('is_approved', true)
            ->where('hari', $hari)
            ->count();

        if ($jadwalHariIni === 0) {
            return null;
        }

        // MySQL DAYOFWEEK: 1=Minggu..7=Sabtu. Ubah dari ISO (1=Senin..7=Minggu)
        $dow = $hari === 7 ? 1 : $hari + 1;

        $dibatalkan = ScheduleException::where('room_id', $room->id)
            ->whereRaw('DAYOFWEEK(tanggal) = ?', [$dow])
            ->count();

        // jumlah pekan sejak pengecualian pertama (minimal 1)
        $pertama = ScheduleException::where('room_id', $room->id)->min('tanggal');
        $pekan = $pertama
            ? max(1, (int) ceil(Carbon::parse($pertama)->diffInDays(now(), true) / 7))
            : 1;

        $rasio = min(1, $dibatalkan / max(1, $pekan * $jadwalHariIni));

        return [
            'sering_batal' => (int) round($rasio * 100),
            'keterangan'   => $rasio >= 0.3
                ? 'Kelas di ruang ini sering dibatalkan, kemungkinan kosong lebih lama'
                : 'Biasanya kelas berjalan sesuai jadwal',
        ];
    }

    /** Jumlah ruang terjadwal per jam pada satu hari, plus jam tersibuk dan tersepi. */
    public function jamPadat(int $hari, ?string $gedung = null): array
    {
        $jadwal = Schedule::with('room')
            ->where('is_approved', true)
            ->where('hari', $hari)
            ->when($gedung, fn ($q) => $q->whereHas('room', fn ($r) => $r->where('gedung', $gedung)))
            ->get();

        $hitung = [];
        for ($j = 7; $j < 17; $j++) {
            $mulai = sprintf('%02d:00:00', $j);
            $hitung[sprintf('%02d.00', $j)] = $jadwal->filter(
                fn ($s) => $s->jam_mulai <= $mulai && $s->jam_selesai > $mulai
            )->count();
        }

        arsort($hitung);

        return [
            'per_jam'  => $hitung,
            'tersibuk' => array_key_first($hitung),
            'tersepi'  => array_key_last($hitung),
        ];
    }
}