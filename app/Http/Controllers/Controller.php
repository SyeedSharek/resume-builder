<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * @OA\Info(
 *     title="TalentHub API",
 *     version="1.0.0",
 *     description="AI-Powered Resume Builder with Integrated Job Marketplace and Learning Management System",
 *     @OA\Contact(
 *         email="api@talenthub.com"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="http://127.0.0.1:8000",
 *     description="TalentHub API Server"
 * )
 * 
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Enter token with Bearer prefix, e.g. 'Bearer {token}'"
 * )
 * 
 * @OA\Tag(
 *     name="Admin Authentication",
 *     description="Admin authentication endpoints"
 * )
 * 
 * @OA\Tag(
 *     name="Customer Authentication", 
 *     description="Customer authentication endpoints"
 * )
 * 
 * @OA\Tag(
 *     name="Instructor Authentication",
 *     description="Instructor authentication endpoints"
 * )
 * 
 * @OA\Tag(
 *     name="Vendor Authentication",
 *     description="Vendor authentication endpoints"
 * )
 * 
 * @OA\Tag(
 *     name="Admin Management",
 *     description="Admin management endpoints"
 * )
 * 
 * @OA\Tag(
 *     name="Customer Services",
 *     description="Customer services endpoints"
 * )
 * 
 * @OA\Tag(
 *     name="Instructor Services",
 *     description="Instructor services endpoints"
 * )
 * 
 * @OA\Tag(
 *     name="Vendor Services",
 *     description="Vendor services endpoints"
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}