<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\ScheduleImport;
use App\Models\Schedule;
use App\Services\AnomalyDetector;
use App\Models\Anomaly;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

class ScheduleUploadController extends Controller
{
    public function create()
    {
        $pending = Schedule::with(['room', 'anomalies'])
            ->where('is_approved', false)
            ->orderBy('room_id')->orderBy('hari')->orderBy('jam_mulai')
            ->get();

        return view('admin.upload', compact('pending'));
    }

    public function store(Request $request, AnomalyDetector $detector)
    {
        $request->validate(['file' => 'required|mimes:xlsx,csv,txt|max:25600']);

        $import = new ScheduleImport;
        Excel::import($import, $request->file('file'));

        $detector->run(); // AI-2

        return redirect()->route('admin.upload')
            ->with('ok', "{$import->masuk} jadwal baru masuk. Silakan tinjau lalu setujui.");
    }

    public function approve()
    {
        $menunggu = Anomaly::where('status', 'menunggu')
            ->whereHas('schedule', fn ($q) => $q->where('is_approved', false))
            ->count();

        if ($menunggu > 0) {
            return back()->withErrors(['approve' => "Masih ada $menunggu peringatan yang belum diputuskan. Selesaikan dulu di halaman Peringatan Anomali."]);
        }

        Schedule::where('is_approved', false)->update(['is_approved' => true]);
        Cache::flush();

        return back()->with('ok', 'Jadwal disetujui dan disimpan.');
    }

    public function discard()
    {
        Schedule::where('is_approved', false)->delete(); // anomalinya ikut terhapus (cascade)

        return back()->with('ok', 'Jadwal yang belum disetujui dibuang.');
    }
}