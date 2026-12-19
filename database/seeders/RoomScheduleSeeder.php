<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\Schedule;
use Illuminate\Database\Seeder;

class RoomScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $gedung = 'Gedung FST';

        // nama ruang => [lantai, [[jam_mulai, jam_selesai], ...]]
        $data = [
            'R. 1.05' => [1, [['07:30', '09:30'], ['13:00', '15:00']]],
            'R. 2.01' => [2, [['09:00', '11:30'], ['14:00', '16:00']]],
            'R. 2.02' => [2, [['07:30', '10:00'], ['10:30', '12:00']]],
            'R. 3.01' => [3, [['08:00', '10:30'], ['13:00', '15:30']]],
            'R. 3.02' => [3, [['12:00', '14:30']]],
        ];

        foreach ($data as $nama => [$lantai, $slots]) {
            $room = Room::firstOrCreate(
                ['nama_ruang' => $nama, 'gedung' => $gedung],
                ['lantai' => $lantai]
            );

            // jadwal yang sama dipakai Senin-Jumat
            foreach (range(1, 5) as $hari) {
                foreach ($slots as [$mulai, $selesai]) {
                    Schedule::firstOrCreate([
                        'room_id'     => $room->id,
                        'hari'        => $hari,
                        'jam_mulai'   => $mulai,
                        'jam_selesai' => $selesai,
                    ], ['is_approved' => true]);
                }
            }
        }
    }
}