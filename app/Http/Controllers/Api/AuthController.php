<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'       => 'required|email',
            'password'    => 'required|string',
            'device_name' => 'nullable|string|max:100',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        return response()->json([
            'token' => $user->createToken($data['device_name'] ?? 'android')->plainTextToken,
            'user'  => $this->profil($user),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Keluar.']);
    }

    public function me(Request $request)
    {
        return response()->json($this->profil($request->user()));
    }

    private function profil(User $u): array
    {
        return [
            'email'          => $u->email,
            'gedung_favorit' => $u->gedung_favorit,
            'ruang_favorit'  => $u->ruang_favorit ?? [],
            'mode'           => $u->mode,
        ];
    }

    public function updatePreferences(Request $request)
    {
        $data = $request->validate([
            'gedung_favorit'  => ['required', \Illuminate\Validation\Rule::exists('rooms', 'gedung')],
            'ruang_favorit'   => 'nullable|array',
            'ruang_favorit.*' => 'integer|exists:rooms,id',
        ]);

        $valid = \App\Models\Room::where('gedung', $data['gedung_favorit'])
            ->whereIn('id', $data['ruang_favorit'] ?? [])->pluck('id')->all();

        $request->user()->update([
            'gedung_favorit' => $data['gedung_favorit'],
            'ruang_favorit'  => $valid,
        ]);

        return response()->json($this->profil($request->user()->fresh()));
    }
}