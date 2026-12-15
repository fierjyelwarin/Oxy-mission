<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthApiController extends Controller
{
    // POST /api/unity/register
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|min:2|max:100',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required|min:6',
            'device_info' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'role'          => 'player',
            'device_info'   => $request->device_info ?? 'Android AR Device',
            'last_login_at' => now(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Registrasi berhasil! Selamat datang di Oxy Mission.',
            'user'    => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ], 201);
    }

    // POST /api/unity/login
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'       => 'required|email',
            'password'    => 'required',
            'device_info' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Email dan password wajib diisi.',
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => false,
                'message' => 'Email atau password salah.',
            ], 401);
        }

        // Catat waktu & perangkat login terakhir agar terpantau di Web Admin
        $user->update([
            'last_login_at' => now(),
            'device_info'   => $request->device_info ?? $user->device_info ?? 'Android AR Device',
        ]);

        $token = $user->createToken('oxy-mission-unity')->plainTextToken;

        return response()->json([
            'status'  => true,
            'message' => 'Login berhasil!',
            'token'   => $token,
            'user'    => [
                'id'            => $user->id,
                'name'          => $user->name,
                'email'         => $user->email,
                'last_login_at' => $user->last_login_at->format('d M Y, H:i'),
            ],
        ]);
    }
}