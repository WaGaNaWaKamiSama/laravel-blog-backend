<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ApiResponseTrait;
use App\Http\LoginRequest;
use App\Http\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Exception;

class AuthController extends Controller
{
    use ApiResponseTrait;

    public function register(RegisterRequest $request)
    {
        \Log::info('Register attempt:', $request->all());
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        \Log::info('Register successful for user: ' . $user->email);

        return $this->successResponse([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ], 'Kayıt başarılı', 201);
    }

    public function login(LoginRequest $request)
    {
        \Log::info('Login attempt:', $request->only('email'));
        
        if (!Auth::attempt($request->only('email', 'password'))) {
            \Log::warning('Login failed for email: ' . $request->email);
            return $this->errorResponse('E-posta veya şifre hatalı', 401);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        \Log::info('Login successful for user: ' . $user->email);

        return $this->successResponse([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ], 'Giriş başarılı');
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return $this->successResponse(null, 'Çıkış başarılı');
        } catch (Exception $e) {
            return $this->errorResponse('Çıkış sırasında bir hata oluştu', 500);
        }
    }

    public function me(Request $request)
    {
        try {
            return $this->successResponse($request->user(), 'Kullanıcı bilgileri');
        } catch (Exception $e) {
            return $this->errorResponse('Kullanıcı bilgileri alınamadı', 500);
        }
    }
}
