<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends BaseApiController
{
    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:6', 'confirmed'],
            ]);

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
            ]);

            $user->assignRole('user');

            $token = $user->createToken('api-token')->plainTextToken;

            return $this->sendResponse([
                'user' => $user->load('roles', 'permissions'),
                'token' => $token,
            ], 'Register berhasil', 201);

        } catch (ValidationException $e) {
            return $this->sendValidationError($e->errors());
        }
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'],
            ]);

            $user = User::where('email', $request->email)->first();

            if (! $user || ! Hash::check($request->password, $user->password)) {
                return $this->sendError('Email atau password salah', null, 401);
            }

            $token = $user->createToken('api-token')->plainTextToken;

            return $this->sendResponse([
                'user' => $user->load('roles', 'permissions'),
                'token' => $token,
            ], 'Login berhasil');

        } catch (ValidationException $e) {
            return $this->sendValidationError($e->errors());
        }
    }

    public function me(Request $request)
    {
        return $this->sendResponse(
            $request->user()->load('roles', 'permissions'),
            'Data user'
        );
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->sendResponse(null, 'Logout berhasil');
    }
}