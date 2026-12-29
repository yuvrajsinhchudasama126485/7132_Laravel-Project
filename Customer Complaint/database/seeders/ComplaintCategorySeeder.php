<?php

namespace Database\Seeders;

use App\Models\ComplaintCategory;
use Illuminate\Database\Seeder;

class ComplaintCategorySeeder extends Seeder
{
    /**
     * Seed default complaint categories.
     */
    public function run(): void
    {
        $categories = [
            [
                'category_name' => 'Billing & Payments',
                'description' => 'Overcharges, duplicate billing, failed refunds, invoice discrepancies, and payment gateway errors.',
            ],
            [
                'category_name' => 'Product Quality',
                'description' => 'Defective items, damaged packaging, missing parts, or products not matching specifications.',
            ],
            [
                'category_name' => 'Delivery & Shipping',
                'description' => 'Late shipments, lost packages, incorrect delivery addresses, and courier handling issues.',
            ],
            [
                'category_name' => 'Technical Support',
                'description' => 'Software bugs, login failures, service outages, and integration or configuration problems.',
            ],
            [
                'category_name' => 'Customer Service',
                'description' => 'Delayed follow-ups, unhelpful support interactions, or communication breakdowns.',
            ],
            [
                'category_name' => 'Account & Security',
                'description' => 'Unauthorized access reports, account lockouts, profile update requests, and privacy concerns.',
            ],
        ];

        foreach ($categories as $category) {
            ComplaintCategory::updateOrCreate(
                ['category_name' => $category['category_name']],
                ['description' => $category['description']]
            );
        }
    }
}
