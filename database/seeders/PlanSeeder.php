<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        Plan::upsert([
            [
                'code' => 'starter',
                'name' => 'Starter',
                'monthly_price' => 499,
                'max_leads' => null,
                'features' => json_encode([]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'professional',
                'name' => 'Professional',
                'monthly_price' => 999,
                'max_leads' => null,
                'features' => json_encode([]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'business',
                'name' => 'Business',
                'monthly_price' => 1999,
                'max_leads' => null,
                'features' => json_encode([]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ], ['code'], ['name', 'monthly_price', 'max_leads', 'features', 'updated_at']);
    }
}
