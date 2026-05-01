<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Ambil semua daftar User dari Database
     */
    public function index()
    {
        // Mengambil semua user agar muncul di tabel Manajemen User React
        return response()->json(User::all(), 200);
    }

    /**
     * Ambil detail user (untuk halaman Profil)
     */
    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan!'], 404);
        }

        return response()->json($user, 200);
    }

    /**
     * Update profil user (nama, email, phone)
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan!'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => [
                'required',
                'digits_between:10,13',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->save();

        return response()->json($user, 200);
    }

    /**
     * Update password user
     *
     * Mendukung payload:
     * - { password, password_confirmation }
     * - { new_password, new_password_confirmation }
     */
    public function updatePassword(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan!'], 404);
        }

        $payload = $request->all();

        if ($request->filled('new_password') && !$request->filled('password')) {
            $payload['password'] = $request->input('new_password');
        }

        if ($request->filled('new_password_confirmation') && !$request->filled('password_confirmation')) {
            $payload['password_confirmation'] = $request->input('new_password_confirmation');
        }

        $validator = Validator::make($payload, [
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user->password = Hash::make($payload['password']);
        $user->save();

        return response()->json([
            'message' => 'Password berhasil diperbarui.',
        ], 200);
    }

    /**
     * Ubah Role User (Admin <-> User)
     */
    public function updateRole(Request $request, $id)
    {
        // 1. Cari usernya di database
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan!'], 404);
        }

        // 2. Update kolom role (Pastikan kolom 'role' ada di database)
        $user->role = $request->role;
        $user->save();

        // 3. Kirim balik data user yang sudah diupdate agar React bisa sinkron
        return response()->json($user, 200);
    }

    /**
     * Hapus User (Opsional: Jika ingin ada fitur hapus)
     */
    public function destroy($id)
    {
        $actor = auth('sanctum')->user();
        if (!$actor) {
            return response()->json(['message' => 'Akses ditolak'], 401);
        }

        if (strtolower((string) $actor->role) !== 'admin') {
            return response()->json(['message' => 'Akses ditolak'], 403);
        }

        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan'], 404);
        }

        try {
            $user->delete();
        } catch (QueryException $e) {
            // SQLSTATE[23000] = integrity constraint violation (FK, unique, etc.)
            if ((string) $e->getCode() === '23000') {
                return response()->json([
                    'message' => 'User memiliki data terkait, tidak dapat dihapus.',
                    'errors' => [
                        'user' => ['Terdapat relasi data yang masih terhubung.'],
                    ],
                ], 409);
            }

            throw $e;
        }

        return response()->json([
            'ok' => true,
            'message' => 'User berhasil dihapus',
        ], 200);
    }
}