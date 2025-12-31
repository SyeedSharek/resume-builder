<?php

namespace App\Http\Controllers\Api\Instructor;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends BaseApiController
{
    /**
     * @OA\Post(
     *     path="/api/v1/instructor/login",
     *     tags={"Instructor Authentication"},
     *     summary="Instructor login",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email", "password"},
     *             @OA\Property(property="email", type="string", format="email", example="instructor@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="password")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Login successful"),
     *     @OA\Response(response=401, description="Invalid credentials"),
     *     @OA\Response(response=403, description="Unauthorized role access")
     * )
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($validated)) {
            return $this->error('Invalid credentials', null, 401);
        }

        $user = Auth::user();

        if (!$user->hasRole('instructor')) {
            Auth::logout();
            return $this->error('Unauthorized role access', ['role' => 'Instructor access required'], 403);
        }

        $token = $user->createToken('instructor-token')->plainTextToken;

        return $this->success([
            'user' => new UserResource($user->load(['profile', 'courses'])),
            'token' => $token,
            'token_type' => 'Bearer'
        ], 'Login successful');
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return $this->success(null, 'Logged out successfully');
    }

    public function profile(Request $request)
    {
        $user = $request->user()->load(['profile', 'courses', 'enrollments']);
        return $this->resource(new UserResource($user), 'Profile retrieved successfully');
    }
}