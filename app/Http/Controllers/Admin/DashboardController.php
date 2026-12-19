<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anomaly;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\ScheduleException;
use App\Services\RoomStatusService;

class DashboardController extends Controller
{
    public function index(RoomStatusService $svc)
    {
        $rooms = Room::orderBy('gedung')->orderBy('lantai')->orderBy('nama_ruang')->get();

        // status tiap ruang saat ini
        $status = $rooms->map(fn ($r) => [
            'room' => $r,
        ] + $svc->forRoom($r));

        $stat = [
            'total_ruang'    => $rooms->count(),
            'kosong'         => $status->where('status', 'Kosong')->count(),
            'digunakan'      => $status->where('status', 'Digunakan')->count(),
            'anomali'        => Anomaly::where('status', 'menunggu')->whereHas('schedule')->count(),
            'belum_disetujui'=> Schedule::where('is_approved', false)->count(),
            'pengecualian'   => ScheduleException::whereDate('tanggal', today())->count(),
        ];

        return view('dashboard', compact('status', 'stat'));
    }
}