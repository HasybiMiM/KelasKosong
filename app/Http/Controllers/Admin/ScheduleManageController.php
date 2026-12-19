<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\Anomaly;
use App\Services\AnomalyDetector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ScheduleManageController extends Controller
{
    public function index(Request $request)
    {
        $rooms = Room::orderBy('gedung')->orderBy('lantai')->orderBy('nama_ruang')->get();

        $schedules = Schedule::with('room')
            ->where('is_approved', true)
            ->when($request->room_id, fn ($q, $id) => $q->where('room_id', $id))
            ->when($request->hari, fn ($q, $h) => $q->where('hari', $h))
            ->orderBy('room_id')->orderBy('hari')->orderBy('jam_mulai')
            ->paginate(20)
            ->withQueryString();

        return view('admin.schedules', compact('rooms', 'schedules'));
    }

    public function store(Request $request, AnomalyDetector $detector)
    {
        $data = $request->validate([
            'room_id'     => 'required|exists:rooms,id',
            'hari'        => 'required|integer|between:1,7',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        Schedule::create($data + ['is_approved' => true]);
        $detector->run();
        Cache::flush();

        return back()->with('ok', 'Jadwal ditambahkan.');
    }

    public function update(Request $request, Schedule $schedule, AnomalyDetector $detector)
    {
        $data = $request->validate([
            'hari'        => 'required|integer|between:1,7',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        $schedule->update($data);

        // periksa ulang: peringatan lama yang masih menunggu dibuang lalu dibuat lagi bila masih bermasalah
        Anomaly::where('status', 'menunggu')->delete();
        $detector->run();
        Cache::flush();

        return back()->with('ok', 'Jadwal diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete(); // anomalinya ikut terhapus (cascade)
        Cache::flush();

        return back()->with('ok', 'Jadwal dihapus.');
    }
}