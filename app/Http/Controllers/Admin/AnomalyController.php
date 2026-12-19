<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anomaly;
use App\Models\Schedule;
use App\Services\AnomalyDetector;
use Illuminate\Http\Request;

class AnomalyController extends Controller
{
    public function index()
    {
        $anomalies = Anomaly::with('schedule.room')
            ->whereHas('schedule')
            ->orderByRaw("status = 'menunggu' desc") // yang menunggu di atas
            ->latest()
            ->get();

        return view('admin.anomalies', compact('anomalies'));
    }

    // Abaikan / konfirmasi (data dibiarkan, hanya status keputusan yang berubah)
    public function decide(Request $request, Anomaly $anomaly)
    {
        $data = $request->validate(['status' => 'required|in:diabaikan,dikonfirmasi']);
        $anomaly->update($data);

        return back()->with('ok', 'Keputusan disimpan.');
    }

    // Perbaiki: admin mengoreksi jam, lalu sistem memeriksa ulang
    public function fix(Request $request, Schedule $schedule, AnomalyDetector $detector)
    {
        $data = $request->validate([
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i',
        ]);

        $schedule->update($data);

        // buang peringatan yang masih menunggu, lalu periksa ulang.
        // Kalau masih bermasalah, peringatan akan muncul lagi.
        Anomaly::where('status', 'menunggu')->delete();
        $detector->run();

        return back()->with('ok', 'Jadwal diperbaiki dan diperiksa ulang.');
    }
}