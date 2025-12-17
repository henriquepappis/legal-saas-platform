<?php

declare(strict_types=1);

namespace Modules\IdentityAccess\Application\Actions;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Modules\IdentityAccess\Application\DTOs\LoginDTO;

class LoginAction
{
    /**
     * @return array{user: User, token: string}
     */
    public function execute(LoginDTO $dto): array
    {
        $user = User::where('email', $dto->email)->first();

        if (! $user || ! Hash::check($dto->password, $user->password)) {
            throw new \Exception('Credenciais inválidas');
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'user' => $user->load('roles.permissions', 'tenant'),
            'token' => $token,
        ];
    }
}
