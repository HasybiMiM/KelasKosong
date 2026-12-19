<?php

namespace App\Services;

use App\Models\Room;
use App\Models\Schedule;
use App\Models\ScheduleException;
use Carbon\Carbon;

class RoomStatusService
{
    const JAM_TUTUP = '17:00';

    public function forRoom(Room $room, ?Carbon $now = null): array
    {
        $now ??= now();
        $jam  = $now->format('H:i:s');
        $hari = $now->dayOfWeekIso;

        // Aturan 1: pengecualian (dibatalkan/online) didahulukan
        $dikecualikan = ScheduleException::where('room_id', $room->id)
            ->whereDate('tanggal', $now->toDateString())
            ->where('jam_mulai', '<=', $jam)
            ->where('jam_selesai', '>', $jam)
            ->exists();

        // Aturan 2: status dari jadwal yang sudah disetujui admin
        $terpakai = Schedule::where('room_id', $room->id)
            ->where('is_approved', true)
            ->where('hari', $hari)
            ->where('jam_mulai', '<=', $jam)
            ->where('jam_selesai', '>', $jam)
            ->exists();

        $kosong = $dikecualikan || ! $terpakai;

        // Aturan 3: kosong sampai jadwal terdekat berikutnya (atau jam tutup)
        $berikutnya = Schedule::where('room_id', $room->id)
            ->where('is_approved', true)
            ->where('hari', $hari)
            ->where('jam_mulai', '>', $jam)
            ->min('jam_mulai');

        return [
            'status'        => $kosong ? 'Kosong' : 'Digunakan',
            'kosong_sampai' => $kosong
                ? ($berikutnya ? substr($berikutnya, 0, 5) : self::JAM_TUTUP)
                : null,
            'label'         => $kosong ? 'Perkiraan' : null, // Aturan 5
        ];
    }
}
