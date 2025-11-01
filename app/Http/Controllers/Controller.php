<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use OpenApi\Attributes as OA;

/**
 * @OA\Info(
 *     version="2.0",
 *     title="LEMS API Documentation",
 *     description="Lebanese Electoral Management System API - Complete documentation for all endpoints",
 *     @OA\Contact(
 *         email="support@lems.gov.lb",
 *         name="LEMS Support"
 *     ),
 *     @OA\License(
 *         name="Proprietary",
 *         url="https://lems.gov.lb/license"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="http://localhost:8000",
 *     description="Local Development Server"
 * )
 * 
 * @OA\Server(
 *     url="https://api.lems.gov.lb",
 *     description="Production Server"
 * )
 * 
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Enter your Sanctum token"
 * )
 * 
 * @OA\Tag(
 *     name="Authentication",
 *     description="User authentication and session management"
 * )
 * 
 * @OA\Tag(
 *     name="Elections",
 *     description="Election management endpoints"
 * )
 * 
 * @OA\Tag(
 *     name="Results",
 *     description="Electoral results calculation and viewing (Lebanese proportional representation)"
 * )
 * 
 * @OA\Tag(
 *     name="Party Analytics",
 *     description="Makina Intikhabiya - Party analytics dashboard for sentiment, demographics, and turnout"
 * )
 * 
 * @OA\Tag(
 *     name="Admin Management",
 *     description="System administration - user, role, and permission management"
 * )
 * 
 * @OA\Tag(
 *     name="Complaints",
 *     description="Electoral complaint filing and adjudication workflow"
 * )
 * 
 * @OA\Tag(
 *     name="Observers",
 *     description="Observer mission management and report submission"
 * )
 * 
 * @OA\Tag(
 *     name="Voters",
 *     description="Voter registration and management"
 * )
 * 
 * @OA\Tag(
 *     name="Candidates",
 *     description="Candidate registration and management"
 * )
 */
abstract class Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}
