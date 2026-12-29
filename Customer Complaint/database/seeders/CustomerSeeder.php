<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Seed sample customer records.
     */
    public function run(): void
    {
        $customers = [
            [
                'customer_name' => 'Aarav Mehta',
                'email' => 'aarav.mehta@example.com',
                'phone' => '+91 98201 44321',
                'address' => '402 Lotus Business Park, Andheri West, Mumbai 400053',
            ],
            [
                'customer_name' => 'Priya Nair',
                'email' => 'priya.nair@example.com',
                'phone' => '+91 98450 78112',
                'address' => '18 MG Road, Indiranagar, Bengaluru 560038',
            ],
            [
                'customer_name' => 'Rohan Sharma',
                'email' => 'rohan.sharma@example.com',
                'phone' => '+91 98111 66209',
                'address' => 'B-24 Green Park Extension, New Delhi 110016',
            ],
            [
                'customer_name' => 'Emily Carter',
                'email' => 'emily.carter@example.com',
                'phone' => '+1 415 555 0194',
                'address' => '742 Market Street, Suite 310, San Francisco, CA 94103',
            ],
            [
                'customer_name' => 'Daniel Brooks',
                'email' => 'daniel.brooks@example.com',
                'phone' => '+1 312 555 0147',
                'address' => '210 W Madison St, Chicago, IL 60606',
            ],
            [
                'customer_name' => 'Sneha Kulkarni',
                'email' => 'sneha.kulkarni@example.com',
                'phone' => '+91 97654 33108',
                'address' => '12 FC Road, Shivajinagar, Pune 411004',
            ],
            [
                'customer_name' => 'Karthik Reddy',
                'email' => 'karthik.reddy@example.com',
                'phone' => '+91 99001 55278',
                'address' => 'Plot 56 Jubilee Hills, Hyderabad 500033',
            ],
            [
                'customer_name' => 'Maya Lin',
                'email' => 'maya.lin@example.com',
                'phone' => '+1 206 555 0172',
                'address' => '880 Pine Street, Seattle, WA 98101',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['email' => $customer['email']],
                $customer
            );
        }
    }
}
