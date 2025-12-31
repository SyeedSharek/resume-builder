<?php

namespace Database\Seeders;

use App\Models\AiQuota;
use App\Models\Role;
use Illuminate\Database\Seeder;

class AiQuotaSeeder extends Seeder
{
    public function run(): void
    {
        $customerRole = Role::where('name', 'customer')->first();
        $instructorRole = Role::where('name', 'instructor')->first();
        $vendorRole = Role::where('name', 'vendor')->first();

        $quotas = [
            // Customer Role Quotas - Free Tier
            [
                'name' => 'Free Tier - AI Resume Generation',
                'role_id' => $customerRole?->id,
                'quota_type' => 'request',
                'limit_value' => 5,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.50,
                'allow_overage' => false
            ],
            [
                'name' => 'Free Tier - Cover Letter Generation',
                'role_id' => $customerRole?->id,
                'quota_type' => 'request',
                'limit_value' => 3,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.30,
                'allow_overage' => false
            ],
            [
                'name' => 'Free Tier - File Storage',
                'role_id' => $customerRole?->id,
                'quota_type' => 'storage',
                'limit_value' => 50,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.05,
                'allow_overage' => false
            ],
            
            // Customer Role Quotas - Basic Plan
            [
                'name' => 'Basic Plan - AI Resume Generation',
                'role_id' => $customerRole?->id,
                'quota_type' => 'request',
                'limit_value' => 25,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.25,
                'allow_overage' => true
            ],
            [
                'name' => 'Basic Plan - Cover Letter Generation',
                'role_id' => $customerRole?->id,
                'quota_type' => 'request',
                'limit_value' => 15,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.20,
                'allow_overage' => true
            ],
            [
                'name' => 'Basic Plan - LinkedIn Optimization',
                'role_id' => $customerRole?->id,
                'quota_type' => 'request',
                'limit_value' => 10,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.35,
                'allow_overage' => true
            ],
            [
                'name' => 'Basic Plan - File Storage',
                'role_id' => $customerRole?->id,
                'quota_type' => 'storage',
                'limit_value' => 500,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.02,
                'allow_overage' => true
            ],
            
            // Customer Role Quotas - Premium Plan
            [
                'name' => 'Premium Plan - AI Resume Generation',
                'role_id' => $customerRole?->id,
                'quota_type' => 'request',
                'limit_value' => 100,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.15,
                'allow_overage' => true
            ],
            [
                'name' => 'Premium Plan - Professional Headshots',
                'role_id' => $customerRole?->id,
                'quota_type' => 'request',
                'limit_value' => 10,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 1.00,
                'allow_overage' => true
            ],
            [
                'name' => 'Premium Plan - Interview Simulation',
                'role_id' => $customerRole?->id,
                'quota_type' => 'request',
                'limit_value' => 5,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 2.50,
                'allow_overage' => true
            ],
            
            // Instructor Role Quotas
            [
                'name' => 'Instructor - Course Content Generation',
                'role_id' => $instructorRole?->id,
                'quota_type' => 'request',
                'limit_value' => 200,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.10,
                'allow_overage' => true
            ],
            [
                'name' => 'Instructor - Assessment Creator',
                'role_id' => $instructorRole?->id,
                'quota_type' => 'request',
                'limit_value' => 50,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.40,
                'allow_overage' => true
            ],
            [
                'name' => 'Instructor - Audio Transcription',
                'role_id' => $instructorRole?->id,
                'quota_type' => 'time',
                'limit_value' => 600,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.10,
                'allow_overage' => true
            ],
            [
                'name' => 'Instructor - File Storage',
                'role_id' => $instructorRole?->id,
                'quota_type' => 'storage',
                'limit_value' => 5000,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.01,
                'allow_overage' => true
            ],
            
            // Vendor/Recruiter Role Quotas
            [
                'name' => 'Recruiter - Job Description Analysis',
                'role_id' => $vendorRole?->id,
                'quota_type' => 'request',
                'limit_value' => 500,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.05,
                'allow_overage' => true
            ],
            [
                'name' => 'Recruiter - Interview Question Generation',
                'role_id' => $vendorRole?->id,
                'quota_type' => 'request',
                'limit_value' => 100,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.20,
                'allow_overage' => true
            ],
            [
                'name' => 'Recruiter - Candidate Screening',
                'role_id' => $vendorRole?->id,
                'quota_type' => 'request',
                'limit_value' => 1000,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.03,
                'allow_overage' => true
            ],
            [
                'name' => 'Recruiter - Audio Transcription',
                'role_id' => $vendorRole?->id,
                'quota_type' => 'time',
                'limit_value' => 1200,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.08,
                'allow_overage' => true
            ],
            
            // Enterprise/Admin Quotas
            [
                'name' => 'Enterprise - Unlimited AI Requests',
                'role_id' => null,
                'quota_type' => 'request',
                'limit_value' => 999999,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.00,
                'allow_overage' => true
            ],
            [
                'name' => 'Enterprise - Unlimited Storage',
                'role_id' => null,
                'quota_type' => 'storage',
                'limit_value' => 999999,
                'period' => 'monthly',
                'is_active' => true,
                'overage_cost' => 0.00,
                'allow_overage' => true
            ],
            
            // Daily Limits for Rate Limiting
            [
                'name' => 'Daily API Rate Limit - Free Users',
                'role_id' => $customerRole?->id,
                'quota_type' => 'request',
                'limit_value' => 10,
                'period' => 'daily',
                'is_active' => true,
                'overage_cost' => 0.00,
                'allow_overage' => false
            ],
            [
                'name' => 'Daily API Rate Limit - Premium Users',
                'role_id' => $customerRole?->id,
                'quota_type' => 'request',
                'limit_value' => 50,
                'period' => 'daily',
                'is_active' => true,
                'overage_cost' => 0.00,
                'allow_overage' => false
            ],
            [
                'name' => 'Daily API Rate Limit - Instructors',
                'role_id' => $instructorRole?->id,
                'quota_type' => 'request',
                'limit_value' => 100,
                'period' => 'daily',
                'is_active' => true,
                'overage_cost' => 0.00,
                'allow_overage' => false
            ],
            [
                'name' => 'Daily API Rate Limit - Recruiters',
                'role_id' => $vendorRole?->id,
                'quota_type' => 'request',
                'limit_value' => 200,
                'period' => 'daily',
                'is_active' => true,
                'overage_cost' => 0.00,
                'allow_overage' => false
            ]
        ];

        foreach ($quotas as $quota) {
            AiQuota::updateOrCreate(
                ['name' => $quota['name']],
                $quota
            );
        }
    }
}