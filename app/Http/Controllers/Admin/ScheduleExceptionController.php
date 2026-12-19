<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\ScheduleException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ScheduleExceptionController extends Controller
{
    public function index()
    {
        $rooms = Room::orderBy('gedung')->orderBy('lantai')->orderBy('nama_ruang')->get();

        $exceptions = ScheduleException::with('room')
            ->orderByDesc('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return view('admin.exceptions', compact('rooms', 'exceptions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id'     => 'required|exists:rooms,id',
            'tanggal'     => 'required|date',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'jenis'       => 'required|in:dibatalkan,online',
        ]);

        ScheduleException::create($data);
        Cache::flush();

        return back()->with('ok', 'Pengecualian dicatat. Ruang akan berstatus Kosong pada waktu tersebut.');
    }

    public function destroy(ScheduleException $exception)
    {
        $exception->delete();
        Cache::flush();

        return back()->with('ok', 'Pengecualian dihapus.');
    }
}