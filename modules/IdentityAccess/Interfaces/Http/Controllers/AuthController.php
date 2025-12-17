<?php

declare(strict_types=1);

namespace Modules\IdentityAccess\Interfaces\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\IdentityAccess\Application\Actions\LoginAction;
use Modules\IdentityAccess\Application\DTOs\LoginDTO;
use Modules\IdentityAccess\Interfaces\Http\Requests\LoginRequest;

class AuthController extends Controller
{
    public function __construct(
        private readonly LoginAction $loginAction
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            /** @var array{email: string, password: string, remember?: bool} $data */
            $data = $request->validated();

            $dto = LoginDTO::fromArray($data);
            $result = $this->loginAction->execute($dto);

            return response()->json([
                'message' => 'Login realizado com sucesso',
                'data' => $result,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Erro ao realizar login', [
                'error' => $e->getMessage(),
                'email' => $request->input('email'),
            ]);

            return response()->json([
                'message' => 'Credenciais inválidas',
            ], 401);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout realizado com sucesso',
        ], 200);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return response()->json([
            'data' => $user->load('roles.permissions', 'tenant'),
        ], 200);
    }
}
