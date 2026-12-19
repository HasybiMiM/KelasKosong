<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Services\ForecastService;
use App\Services\RoomStatusService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StudentRoomController extends Controller
{
    public function index(Request $request, RoomStatusService $svc, ForecastService $fc)
    {
        $user = $request->user();

        // belum memilih gedung -> arahkan ke pengaturan
        if (! $user->gedung_favorit) {
            return redirect()->route('settings.edit')
                ->with('ok', 'Pilih gedung dulu supaya daftar ruang bisa disesuaikan.');
        }

        // ?at= hanya untuk testing (non-produksi)
        $now = ($request->filled('at') && ! app()->isProduction())
            ? Carbon::parse($request->at)
            : now();

        $favorit = $user->ruang_favorit ?? [];

        $daftar = Room::where('gedung', $user->gedung_favorit)
            ->orderBy('lantai')->orderBy('nama_ruang')->get()
            ->map(function ($r) use ($svc, $fc, $now, $favorit) {
                $status = $svc->forRoom($r, $now);

                return [
                    'room'      => $r,
                    'favorit'   => in_array($r->id, $favorit),
                    'perkiraan' => $status['status'] === 'Kosong' ? $fc->peluang($r, $now) : null,
                ] + $status;
            })
            // favorit dulu -> yang kosong -> yang kosong paling lama
            ->sortBy([
                fn ($a, $b) => $b['favorit'] <=> $a['favorit'],
                fn ($a, $b) => ($a['status'] === 'Kosong' ? 0 : 1) <=> ($b['status'] === 'Kosong' ? 0 : 1),
                fn ($a, $b) => strcmp($b['kosong_sampai'] ?? '', $a['kosong_sampai'] ?? ''),
            ])
            ->values();

        return view('student.rooms', [
            'daftar' => $daftar,
            'kosong' => $daftar->where('status', 'Kosong')->count(),
            'now'    => $now,
            'user'   => $user,
        ]);
    }
}