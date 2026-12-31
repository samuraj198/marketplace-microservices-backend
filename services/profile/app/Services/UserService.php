<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpKernel\Exception\HttpException;

class UserService
{
    public function register(array $data): array
    {
        Log::info("UserService: creating user", [
            'email' => $data['email']
        ]);
        try {
            [$user , $token] = DB::transaction(function () use ($data) {
                $user = User::create($data);
                $token = JWTAuth::fromUser($user);

                return [$user, $token];
            });

            Log::info("UserService: user created", [
                'user_id' => $user->id,
                'email' => $user->email
            ]);

            return [$user, $token];
        } catch (\Throwable $e) {
            Log::error("UserService: user created failed", [
                'email' => $data['email'],
                'message' => $e->getMessage(),
                'exception' => get_class($e)
            ]);

            throw new HttpException(500, 'Не удалось совершить регистрацию, попробуйте позже');
        }
    }

    public function auth(array $data): array
    {
        Log::info("UserService: authing user", [
            'email' => $data['email']
        ]);
        try {
            if (!$token = JWTAuth::attempt($data)) {
                Log::warning("UserService: wrong try", [
                    'email' => $data['email']
                ]);

                throw new AuthenticationException('Неверные данные пользователя');
            }
            /** @var User|null $user */
            $user = auth('api')->user();

            Log::info("UserService: authed user", [
                'user_id' => $user->id,
                'email' => $user->email
            ]);

            return [$user, $token];
        } catch (AuthenticationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('UserService: authed user failed', [
                'email' => $data['email'],
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);
            throw new HttpException(500, 'Не удалось совершить авторизацию, попробуйте позже');
        }
    }

    public function me(): User
    {
        /** @var User|null $user */
        $user = auth('api')->user();

        return $user;
    }

    public function logout(): void
    {
        $userId = auth('api')->id();
        Log::info('UserService: log outing user', [
            'user_id' => $userId
        ]);
        try {
            auth('api')->logout();

            Log::info('UserService: user logged out', [
                'user_id' => $userId
            ]);
        } catch (\Throwable $e) {
            Log::error('UserService user logged out failed', [
                'user_id' => $userId,
                'message' => $e->getMessage(),
                'exception' => get_class($e)
            ]);

            throw new HttpException(500, 'Не удалось выйти из системы, попробуйте позже');
        }
    }
}
