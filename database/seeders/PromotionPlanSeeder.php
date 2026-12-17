<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PromotionPlan;

class PromotionPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter Spotlight',
                'description' => 'Featured in our daily newsletter for 1 day.',
                'price' => 29.00,
                'duration_days' => 1,
            ],
            [
                'name' => 'Homepage Feature',
                'description' => 'Pinned to the CraveBooks homepage for 3 days plus newsletter mention.',
                'price' => 59.00,
                'duration_days' => 3,
            ],
            [
                'name' => 'Social & Newsletter Blast',
                'description' => 'Dedicated email blast and social media promotion for 5 days.',
                'price' => 99.00,
                'duration_days' => 5,
            ],
            [
                'name' => 'Bestseller Launch Package',
                'description' => 'Full 7-day homepage banner, top newsletter slot, and social campaign.',
                'price' => 149.00,
                'duration_days' => 7,
            ],
        ];

        foreach ($plans as $plan) {
            PromotionPlan::firstOrCreate(['name' => $plan['name']], $plan);
        }
    }
}
