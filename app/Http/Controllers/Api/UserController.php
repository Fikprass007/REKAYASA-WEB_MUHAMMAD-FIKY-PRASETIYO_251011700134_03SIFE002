<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $users = User::query()
            ->orderBy('id')
            ->paginate($request->integer('per_page', 15));

        return response()->json([
            'message' => 'Data users berhasil dimuat.',
            'data' => $users->items(),
            'meta' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
            ],
        ]);
    }

    /**
     * Full list (unpaginated) used by DataTables-style clients.
     */
    public function getData(): JsonResponse
    {
        $users = User::query()
            ->orderBy('id')
            ->get(['id', 'name', 'email', 'phone', 'address', 'role']);

        return response()->json([
            'message' => 'Data users berhasil dimuat.',
            'data' => $users,
        ]);
    }

    public function store(UserRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['role'] ??= 'user';

        $user = User::create($data);

        return response()->json([
            'message' => 'User berhasil dibuat.',
            'data' => $user->only(['id', 'name', 'email', 'phone', 'address', 'role']),
        ], 201);
    }

    public function show(User $user): JsonResponse
    {
        return response()->json([
            'message' => 'Data user berhasil dimuat.',
            'data' => $user->only(['id', 'name', 'email', 'phone', 'address', 'role']),
        ]);
    }

    public function update(UserRequest $request, User $user): JsonResponse
    {
        $data = array_filter($request->validated(), fn (mixed $value): bool => $value !== null);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return response()->json([
            'message' => 'User berhasil diubah.',
            'data' => $user->fresh()->only(['id', 'name', 'email', 'phone', 'address', 'role']),
        ]);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($user->is($request->user())) {
            return response()->json([
                'message' => 'Anda tidak dapat menghapus akun yang sedang login.',
            ], 422);
        }

        $user->delete();

        return response()->json([
            'message' => 'User berhasil dihapus.',
        ]);
    }
}
