<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Laravel\Mcp\Request;

class UserController extends Controller
{
    /**
     * Listar todos os usuários.
     */
    public function index(): JsonResponse
    {
        $users = User::query()
            ->select(['id', 'name', 'email', 'role', 'created_at'])
            ->latest()
            ->paginate(15);

        return response()->json($users);
    }

    /**
     * Criar um novo usuário.
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        return response()->json([
            'message' => 'Usuário criado com sucesso.',
            'user' => $user->only([
                'id',
                'name',
                'email',
                'role',
            ]),
        ], 201);
    }

    /**
     * Exibir um usuário específico.
     */
    public function show(User $user): JsonResponse
    {
        return response()->json([
            'user' => $user->only([
                'id',
                'name',
                'email',
                'role',
                'created_at',
            ]),
        ]);
    }

    /**
     * Atualizar um usuário.
     */
    public function update(
        UpdateUserRequest $request,
        User $user
    ): JsonResponse {

        $data = $request->validated();

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return response()->json([
            'message' => 'Usuário atualizado com sucesso.',
            'user' => $user->only([
                'id',
                'name',
                'email',
                'role',
            ]),
        ]);
    }

    /**
     * Excluir um usuário.
     */
    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($user->is($request->user())) {
            return response()->json([
                'message' => 'Você não pode excluir sua própria conta.',
            ], 403);
        }

        $user->delete();

        return response()->json([
            'message' => 'Usuário excluído com sucesso.',
        ]);
    }
}
