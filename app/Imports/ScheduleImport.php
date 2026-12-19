<?php

namespace App\Imports;

use App\Models\Room;
use App\Models\Schedule;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ScheduleImport implements ToCollection, WithHeadingRow
{
    public int $masuk = 0;

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            // lewati baris kosong
            if (empty($row['ruang']) || empty($row['gedung'])) continue;

            $room = Room::firstOrCreate(
                ['nama_ruang' => trim($row['ruang']), 'gedung' => trim($row['gedung'])],
                ['lantai' => (int) $row['lantai']]
            );

            // firstOrCreate: baris duplikat tidak masuk dua kali
            $schedule = Schedule::firstOrCreate([
                'room_id'     => $room->id,
                'hari'        => $this->hari($row['hari']),
                'jam_mulai'   => $this->jam($row['jam_mulai']),
                'jam_selesai' => $this->jam($row['jam_selesai']),
            ], ['is_approved' => false]);

            if ($schedule->wasRecentlyCreated) $this->masuk++;
        }
    }

    // Seragamkan "7.30", "0730", "07:30", atau sel jam Excel -> "07:30"
    // Seragamkan "7.30", "7,30", "07:30", "0730", "7", atau sel jam Excel -> "07:30"
    private function jam($v): string
    {
        // 1. Sel berformat jam di Excel: pecahan hari (0.3125 = 07:30)
        if (is_numeric($v) && (float) $v > 0 && (float) $v < 1) {
            $menit = (int) round($v * 1440);
            return sprintf('%02d:%02d', intdiv($menit, 60), $menit % 60);
        }

        $s = trim((string) $v);

        // 2. Ada pemisah (. , :) -> "7.30", "07:30", "9,00"
        if (preg_match('/^(\d{1,2})\s*[.:,]\s*(\d{1,2})$/', $s, $m)) {
            $jam = (int) $m[1];
            // "7.3" ditulis ringkas berarti 7.30, bukan 7.03
            $menit = strlen($m[2]) === 1 ? (int) $m[2] * 10 : (int) $m[2];
        }
        // 3. Tanpa pemisah -> "0730", "730", "7", "13"
        elseif (preg_match('/^\d{1,4}$/', $s)) {
            $d = str_pad($s, strlen($s) <= 2 ? strlen($s) : 4, '0', STR_PAD_LEFT);
            if (strlen($d) <= 2) {
                $jam = (int) $d;
                $menit = 0;
            } else {
                $jam = (int) substr($d, 0, 2);
                $menit = (int) substr($d, 2, 2);
            }
        } else {
            return '00:00';
        }

        // jam di luar rentang -> tandai sebagai tidak valid, jangan bikin SQL error
        if ($jam > 23 || $menit > 59) {
            return '00:00';
        }

        return sprintf('%02d:%02d', $jam, $menit);
    }

    private function hari($v): int
    {
        $peta = ['senin'=>1,'selasa'=>2,'rabu'=>3,'kamis'=>4,'jumat'=>5,'sabtu'=>6,'minggu'=>7];
        return $peta[strtolower(trim((string) $v))] ?? 0;
    }
}