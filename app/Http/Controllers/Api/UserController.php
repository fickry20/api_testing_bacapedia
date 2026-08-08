<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * GET /api/anggota
     * Admin: Lihat semua daftar pengguna/anggota
     */
    public function index(): JsonResponse
    {
        $users = User::select('id', 'user_id', 'nama', 'email', 'role', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Daftar anggota berhasil diambil',
            'data'    => $users,
        ], 200);
    }

    /**
     * GET /api/anggota/{id}
     * Admin: Lihat detail satu pengguna
     */
    public function show($id): JsonResponse
    {
        $user = User::select('id', 'user_id', 'nama', 'email', 'role', 'created_at')
            ->findOrFail($id);

        return response()->json([
            'message' => 'Detail anggota berhasil diambil',
            'data'    => $user,
        ], 200);
    }

    /**
     * PUT/PATCH /api/anggota/{id}
     * Admin: Update data pengguna (nama, email, role, password)
     */
    public function update(Request $request, $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nama'  => 'sometimes|string|max:255',
            'email' => ['sometimes', 'string', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'role'  => 'sometimes|in:Admin,Petugas,Anggota',
            'password' => 'sometimes|string|min:6',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'message' => 'Data anggota berhasil diperbarui',
            'data'    => $user->only(['id', 'user_id', 'nama', 'email', 'role']),
        ], 200);
    }

    /**
     * DELETE /api/anggota/{id}
     * Admin: Hapus pengguna
     */
    public function destroy($id): JsonResponse
    {
        $user = User::findOrFail($id);

        // Prevent self-deletion
        if (auth()->id() === $user->id) {
            return response()->json([
                'message' => 'Tidak dapat menghapus akun Anda sendiri.'
            ], 422);
        }

        $user->delete();

        return response()->json([
            'message' => 'Anggota berhasil dihapus'
        ], 200);
    }
}
