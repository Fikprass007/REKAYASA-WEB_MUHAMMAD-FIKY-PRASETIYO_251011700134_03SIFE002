<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index(): View
    {
        return view('admin.users');
    }

    /**
     * JSON feed for the DataTables AJAX request on the users page.
     */
    public function data(): JsonResponse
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

    public function update(UserRequest $request, User $user): JsonResponse
    {
        $data = array_filter($request->validated(), fn (mixed $value): bool => $value !== null);

        $user->update($data);

        return response()->json([
            'message' => 'User berhasil diubah.',
            'data' => $user->fresh()->only(['id', 'name', 'email', 'phone', 'address', 'role']),
        ]);
    }

    public function destroy(User $user): JsonResponse
    {
        if ($user->is(auth()->user())) {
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
