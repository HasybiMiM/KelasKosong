<?php

namespace App\Services;

use App\Models\Anomaly;
use App\Models\Schedule;

class AnomalyDetector
{
    public function run(): void
    {
        // 1. Jam tidak valid
        Schedule::whereColumn('jam_selesai', '<=', 'jam_mulai')->each(fn ($s) =>
            Anomaly::firstOrCreate(
                ['schedule_id' => $s->id, 'tipe' => 'jam_tidak_valid'],
                ['pesan' => 'Jam selesai lebih awal dari jam mulai']
            ));

        // 2. Bentrok: ruang & hari sama, jam beririsan
        $bentrok = Schedule::from('schedules as a')
            ->join('schedules as b', function ($j) {
                $j->on('a.room_id', '=', 'b.room_id')
                  ->on('a.hari', '=', 'b.hari')
                  ->whereColumn('a.id', '<', 'b.id')
                  ->whereColumn('a.jam_mulai', '<', 'b.jam_selesai')
                  ->whereColumn('a.jam_selesai', '>', 'b.jam_mulai');
            })
            ->get(['a.id as a_id', 'b.id as b_id']);

        foreach ($bentrok as $r) {
            Anomaly::firstOrCreate(
                ['schedule_id' => $r->a_id, 'tipe' => 'bentrok'],
                ['pesan' => "Bentrok dengan jadwal #{$r->b_id}"]
            );
        }

        // 3. Data lama (> 6 bulan tidak diperbarui)
        Schedule::where('updated_at', '<', now()->subMonths(6))->each(fn ($s) =>
            Anomaly::firstOrCreate(
                ['schedule_id' => $s->id, 'tipe' => 'data_lama'],
                ['pesan' => 'Jadwal lama tidak diperbarui']
            ));
    }
}