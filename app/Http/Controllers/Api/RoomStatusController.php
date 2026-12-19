<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Services\RoomStatusService;
use App\Services\ForecastService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class RoomStatusController extends Controller
{
    public function index(Request $request, RoomStatusService $svc)
    {
        $request->validate([
            'gedung' => 'nullable|string|max:100',
            'at'     => 'nullable|date',
        ]);

        $testing = $request->filled('at') && ! app()->isProduction();
        $now     = $testing ? Carbon::parse($request->at) : now();
        
        $bangun = function () use ($request, $svc, $now) {
            $rooms = Room::when($request->gedung, fn ($q, $g) => $q->where('gedung', $g))
                ->orderBy('lantai')->orderBy('nama_ruang')
                ->get();

            return $rooms->map(fn ($r) => [
                'id'     => $r->id,
                'ruang'  => $r->nama_ruang,
                'gedung' => $r->gedung,
                'lantai' => $r->lantai,
            ] + $svc->forRoom($r, $now))->values()->all(); // <- ->all() mengubah jadi array
        };

        $data = $testing
            ? $bangun()
            : Cache::remember('status:' . ($request->gedung ?? 'semua'), 60, $bangun);

        return response()->json([
            'diperbarui' => $now->format('H.i'),
            'data'       => $data,
        ]);
    }
    public function buildings()
    {
        $data = Room::orderBy('gedung')->orderBy('lantai')->orderBy('nama_ruang')
            ->get(['id', 'nama_ruang', 'gedung', 'lantai'])
            ->groupBy('gedung')
            ->map(fn ($rooms, $gedung) => [
                'gedung' => $gedung,
                'ruang'  => $rooms->map(fn ($r) => [
                    'id'     => $r->id,
                    'nama'   => $r->nama_ruang,
                    'lantai' => $r->lantai,
                ])->values(),
            ])
            ->values();

        return response()->json(['data' => $data]);
    }

    public function mine(Request $request, RoomStatusService $svc, ForecastService $fc)
    {
        $user = $request->user();

        if (! $user->gedung_favorit) {
            return response()->json(['message' => 'Pilih gedung dulu.'], 422);
        }

        $now     = ($request->filled('at') && ! app()->isProduction())
            ? Carbon::parse($request->at) : now();
        $favorit = $user->ruang_favorit ?? [];

        $data = Room::where('gedung', $user->gedung_favorit)
            ->orderBy('lantai')->orderBy('nama_ruang')->get()
            ->map(function ($r) use ($svc, $fc, $now, $favorit) {
                $status = $svc->forRoom($r, $now);

                return [
                    'id'        => $r->id,
                    'ruang'     => $r->nama_ruang,
                    'gedung'    => $r->gedung,
                    'lantai'    => $r->lantai,
                    'favorit'   => in_array($r->id, $favorit),
                    'perkiraan' => $status['status'] === 'Kosong' ? $fc->peluang($r, $now) : null,
                ] + $status;
            })
            ->sortBy([
                fn ($a, $b) => $b['favorit'] <=> $a['favorit'],
                fn ($a, $b) => ($a['status'] === 'Kosong' ? 0 : 1) <=> ($b['status'] === 'Kosong' ? 0 : 1),
                fn ($a, $b) => strcmp($b['kosong_sampai'] ?? '', $a['kosong_sampai'] ?? ''),
            ])
            ->values()->all();

        return response()->json([
            'diperbarui' => $now->format('H.i'),
            'gedung'     => $user->gedung_favorit,
            'data'       => $data,
        ]);
    }
}