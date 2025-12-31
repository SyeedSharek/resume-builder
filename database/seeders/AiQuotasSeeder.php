<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AiQuota;
use App\Models\Role;

class AiQuotasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = Role::all();

        foreach ($roles as $role) {
            $quotas = [
                [
                    'name' => 'Basic AI Requests',
                    'role_id' => $role->id,
                    'quota_type' => 'request',
                    'limit_value' => 100,
                    'period' => 'monthly',
                    'is_active' => true,
                    'overage_cost' => 0.02,
                    'allow_overage' => true,
                ],
                [
                    'name' => 'Premium AI Requests',
                    'role_id' => $role->id,
                    'quota_type' => 'request',
                    'limit_value' => 500,
                    'period' => 'monthly',
                    'is_active' => true,
                    'overage_cost' => 0.01,
                    'allow_overage' => true,
                ],
                [
                    'name' => 'AI Image Generation',
                    'role_id' => $role->id,
                    'quota_type' => 'request',
                    'limit_value' => 50,
                    'period' => 'monthly',
                    'is_active' => true,
                    'overage_cost' => 0.05,
                    'allow_overage' => false,
                ],
            ];

            foreach ($quotas as $quota) {
                AiQuota::create($quota);
            }
        }
    }
}