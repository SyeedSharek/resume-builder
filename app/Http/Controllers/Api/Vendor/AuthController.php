<?php

namespace App\Http\Controllers\Api\Vendor;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends BaseApiController
{
    /**
     * @OA\Post(
     *     path="/api/v1/vendor/login",
     *     tags={"Vendor Authentication"},
     *     summary="Vendor login",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email", "password"},
     *             @OA\Property(property="email", type="string", format="email", example="vendor@example.com"),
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

        if (!$user->hasRole('vendor')) {
            Auth::logout();
            return $this->error('Unauthorized role access', ['role' => 'Vendor access required'], 403);
        }

        $token = $user->createToken('vendor-token')->plainTextToken;

        return $this->success([
            'user' => new UserResource($user->load(['profile', 'company'])),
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
        $user = $request->user()->load(['profile', 'company', 'company.jobs']);
        return $this->resource(new UserResource($user), 'Profile retrieved successfully');
    }
}