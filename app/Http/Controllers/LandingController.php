<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Services\RoomStatusService;
use Illuminate\Support\Facades\Cache;

class LandingController extends Controller
{
    public function index(RoomStatusService $svc)
    {
        // ringkasan publik, di-cache 60 detik (array, bukan Collection)
        $ringkas = Cache::remember('landing:ringkas', 60, function () use ($svc) {
            $status = Room::orderBy('gedung')->orderBy('lantai')->orderBy('nama_ruang')->get()
                ->map(fn ($r) => [
                    'ruang'  => $r->nama_ruang,
                    'lantai' => $r->lantai,
                    'gedung' => $r->gedung,
                ] + $svc->forRoom($r));

            return [
                'total'  => $status->count(),
                'kosong' => $status->where('status', 'Kosong')->count(),
                'contoh' => $status->where('status', 'Kosong')->take(4)->values()->all(),
            ];
        });

        return view('welcome', compact('ringkas'));
    }
}