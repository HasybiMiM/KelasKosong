<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentSettingController extends Controller
{
    public function edit(Request $request)
    {
        return view('student.settings', [
            'user'       => $request->user(),
            'gedungList' => Room::distinct()->orderBy('gedung')->pluck('gedung'),
            'rooms'      => Room::orderBy('gedung')->orderBy('lantai')->orderBy('nama_ruang')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'gedung_favorit' => ['required', Rule::exists('rooms', 'gedung')],
            'ruang_favorit'  => 'nullable|array',
            'ruang_favorit.*'=> 'integer|exists:rooms,id',
            'mode'           => 'required|in:web,pwa,widget',
        ]);

        // simpan hanya ruang yang memang ada di gedung terpilih
        $valid = Room::where('gedung', $data['gedung_favorit'])
            ->whereIn('id', $data['ruang_favorit'] ?? [])
            ->pluck('id')->all();

        $request->user()->update([
            'gedung_favorit' => $data['gedung_favorit'],
            'ruang_favorit'  => $valid,
            'mode'           => $data['mode'],
        ]);

        return redirect()->route('student.rooms')->with('ok', 'Pengaturan disimpan.');
    }
}