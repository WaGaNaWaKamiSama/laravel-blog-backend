<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Exception;

class AuthService
{
    public function register(array $data)
    {
        try {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $role = \Spatie\Permission\Models\Role::where('name', 'user')->first();
            if ($role) {
                $user->assignRole($role);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user
            ];
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) {
                throw new Exception('Bu e-posta adresi zaten kullanılmaktadır.');
            }
            throw new Exception('Üyelik oluşturulurken sorun yaşandı. Tekrar deneyiniz.');
        } catch (\Exception $e) {
            throw new Exception('Üyelik oluşturulurken sorun yaşandı. Tekrar deneyiniz.');
        }
    }

    public function login(array $credentials)
    {
        if (!Auth::attempt($credentials)) {
            throw new Exception('E-posta veya şifre hatalı');
        }

        $user = Auth::user();

        // Eski kullanıcıların yetkisiz kalmaması için rol kontrolü ve ataması
        if ($user->roles()->count() === 0) {
            $role = \Spatie\Permission\Models\Role::where('name', 'user')->first();
            if ($role) {
                $user->assignRole($role);
            }
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ];
    }

    public function logout($user)
    {
        $user->currentAccessToken()->delete();
        return true;
    }
}