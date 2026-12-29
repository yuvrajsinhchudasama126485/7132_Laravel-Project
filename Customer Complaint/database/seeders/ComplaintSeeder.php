<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\ComplaintResponse;
use App\Models\Customer;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    /**
     * Seed realistic complaints and responses across the past 6 months.
     */
    public function run(): void
    {
        $customers = Customer::all()->keyBy('email');
        $categories = ComplaintCategory::all()->keyBy('category_name');

        if ($customers->isEmpty() || $categories->isEmpty()) {
            return;
        }

        $year = now()->format('Y');

        $records = [
            [
                'seq' => 1,
                'customer' => 'aarav.mehta@example.com',
                'category' => 'Billing & Payments',
                'subject' => 'Duplicate charge on monthly invoice',
                'description' => 'I was charged twice for my October subscription renewal on invoice INV-4021. Please review and issue a refund for the extra charge.',
                'priority' => 'High',
                'status' => 'Resolved',
                'months_ago' => 5,
                'day' => 8,
                'resolved_days' => 3,
                'remarks' => 'Duplicate transaction verified and refunded to original card.',
                'responses' => [
                    ['by' => 'System Admin', 'days_after' => 1, 'msg' => 'We confirmed the duplicate charge with our payment gateway and initiated a full refund.'],
                    ['by' => 'Support Agent', 'days_after' => 3, 'msg' => 'Refund reference #RF-99104 has cleared. Marking this complaint as resolved.'],
                ],
            ],
            [
                'seq' => 2,
                'customer' => 'priya.nair@example.com',
                'category' => 'Delivery & Shipping',
                'subject' => 'Package delayed beyond estimated date',
                'description' => 'Order #ORD-8821 was expected five days ago, and tracking still shows it stuck at the regional hub.',
                'priority' => 'Medium',
                'status' => 'Resolved',
                'months_ago' => 5,
                'day' => 19,
                'resolved_days' => 4,
                'remarks' => 'Escalated with courier partner; delivered successfully.',
                'responses' => [
                    ['by' => 'Support Agent', 'days_after' => 1, 'msg' => 'We contacted the courier hub and expedited dispatch for order #ORD-8821.'],
                    ['by' => 'Support Agent', 'days_after' => 4, 'msg' => 'Customer confirmed package delivery in good condition.'],
                ],
            ],
            [
                'seq' => 3,
                'customer' => 'rohan.sharma@example.com',
                'category' => 'Product Quality',
                'subject' => 'Received damaged outer casing',
                'description' => 'Upon unboxing the hardware unit, the side casing had a noticeable crack along the corner.',
                'priority' => 'High',
                'status' => 'Resolved',
                'months_ago' => 4,
                'day' => 6,
                'resolved_days' => 5,
                'remarks' => 'Replacement unit shipped free of charge.',
                'responses' => [
                    ['by' => 'System Admin', 'days_after' => 2, 'msg' => 'Replacement approved based on the inspection photos provided.'],
                ],
            ],
            [
                'seq' => 4,
                'customer' => 'emily.carter@example.com',
                'category' => 'Technical Support',
                'subject' => 'Two-factor SMS codes not arriving',
                'description' => 'Since updating my phone carrier, SMS verification codes fail to arrive when signing into the portal.',
                'priority' => 'Urgent',
                'status' => 'Resolved',
                'months_ago' => 4,
                'day' => 17,
                'resolved_days' => 1,
                'remarks' => 'Migrated customer to authenticator app and verified access.',
                'responses' => [
                    ['by' => 'System Admin', 'days_after' => 0, 'msg' => 'Temporarily enabled backup code access and switched SMS routing to secondary provider.'],
                ],
            ],
            [
                'seq' => 5,
                'customer' => 'daniel.brooks@example.com',
                'category' => 'Customer Service',
                'subject' => 'Unanswered follow-up email request',
                'description' => 'I emailed support four days ago regarding onboarding setup and have not received a response yet.',
                'priority' => 'Low',
                'status' => 'Resolved',
                'months_ago' => 3,
                'day' => 9,
                'resolved_days' => 2,
                'remarks' => 'Completed onboarding call with customer.',
                'responses' => [
                    ['by' => 'Support Agent', 'days_after' => 1, 'msg' => 'Apologies for the delay—your ticket was caught in spam filtering. We scheduled your call for tomorrow.'],
                ],
            ],
            [
                'seq' => 6,
                'customer' => 'sneha.kulkarni@example.com',
                'category' => 'Billing & Payments',
                'subject' => 'Incorrect tax rate on annual invoice',
                'description' => 'GST appears calculated at the wrong bracket on our annual invoice generated last week.',
                'priority' => 'Medium',
                'status' => 'Rejected',
                'months_ago' => 3,
                'day' => 21,
                'resolved_days' => 3,
                'remarks' => 'Tax rate matches updated statutory rules; breakdown shared.',
                'responses' => [
                    ['by' => 'System Admin', 'days_after' => 3, 'msg' => 'Our finance team reviewed the invoice and confirmed the applied tax slab is legally required for this service tier.'],
                ],
            ],
            [
                'seq' => 7,
                'customer' => 'karthik.reddy@example.com',
                'category' => 'Technical Support',
                'subject' => 'CSV export times out for large reports',
                'description' => 'Whenever I export more than 10,000 rows from the analytics page, the request returns a 504 timeout.',
                'priority' => 'High',
                'status' => 'Resolved',
                'months_ago' => 2,
                'day' => 4,
                'resolved_days' => 6,
                'remarks' => 'Streaming export fix deployed in latest release.',
                'responses' => [
                    ['by' => 'Support Agent', 'days_after' => 2, 'msg' => 'Engineering reproduced the timeout and is testing a chunked export endpoint.'],
                    ['by' => 'System Admin', 'days_after' => 6, 'msg' => 'Patch deployed to production. Exports up to 200k rows now complete smoothly.'],
                ],
            ],
            [
                'seq' => 8,
                'customer' => 'maya.lin@example.com',
                'category' => 'Product Quality',
                'subject' => 'Missing accessory cable inside box',
                'description' => 'The package contained the main device and manual, but the power adapter cable was missing.',
                'priority' => 'Medium',
                'status' => 'Resolved',
                'months_ago' => 2,
                'day' => 13,
                'resolved_days' => 2,
                'remarks' => 'Express shipped missing cable.',
                'responses' => [
                    ['by' => 'Support Agent', 'days_after' => 1, 'msg' => 'We dispatched the missing adapter cable via express courier.'],
                ],
            ],
            [
                'seq' => 9,
                'customer' => 'aarav.mehta@example.com',
                'category' => 'Account & Security',
                'subject' => 'Unable to revoke old API token',
                'description' => 'Clicking the revoke button on an expired API token shows a confirmation banner, but the token stays visible.',
                'priority' => 'Urgent',
                'status' => 'In Progress',
                'months_ago' => 1,
                'day' => 5,
                'resolved_days' => null,
                'remarks' => 'Assigned to security engineering team for hotfix.',
                'responses' => [
                    ['by' => 'System Admin', 'days_after' => 1, 'msg' => 'We confirmed the token is invalidated server-side; fixing the UI cache sync bug now.'],
                ],
            ],
            [
                'seq' => 10,
                'customer' => 'priya.nair@example.com',
                'category' => 'Billing & Payments',
                'subject' => 'Promo discount not applied at checkout',
                'description' => 'Entered code SAVE15 before completing order #ORD-9104, yet the full retail amount was billed.',
                'priority' => 'Medium',
                'status' => 'In Progress',
                'months_ago' => 1,
                'day' => 12,
                'resolved_days' => null,
                'remarks' => 'Awaiting confirmation from billing team on coupon eligibility.',
                'responses' => [
                    ['by' => 'Support Agent', 'days_after' => 1, 'msg' => 'Checking order subtotal rules for the SAVE15 promo code.'],
                ],
            ],
            [
                'seq' => 11,
                'customer' => 'rohan.sharma@example.com',
                'category' => 'Delivery & Shipping',
                'subject' => 'Wrong color variant delivered',
                'description' => 'I ordered Matte Black but received Silver Gray instead. Please arrange an exchange pickup.',
                'priority' => 'High',
                'status' => 'In Progress',
                'months_ago' => 1,
                'day' => 20,
                'resolved_days' => null,
                'remarks' => 'Reverse pickup scheduled for tomorrow morning.',
                'responses' => [
                    ['by' => 'Support Agent', 'days_after' => 1, 'msg' => 'Exchange order created. Please keep the original packaging ready for pickup.'],
                ],
            ],
            [
                'seq' => 12,
                'customer' => 'emily.carter@example.com',
                'category' => 'Account & Security',
                'subject' => 'Request to remove inactive team member',
                'description' => 'Former contractor email still appears in our workspace audit log and we need it deactivated permanently.',
                'priority' => 'High',
                'status' => 'Resolved',
                'months_ago' => 1,
                'day' => 24,
                'resolved_days' => 1,
                'remarks' => 'Account deactivated; historical audit entries preserved per policy.',
                'responses' => [
                    ['by' => 'System Admin', 'days_after' => 1, 'msg' => 'Access revoked immediately and sessions terminated.'],
                ],
            ],
            [
                'seq' => 13,
                'customer' => 'daniel.brooks@example.com',
                'category' => 'Technical Support',
                'subject' => 'Mobile app crashes on notification tap',
                'description' => 'Tapping a complaint update push notification closes the iOS app instantly on version 4.2.',
                'priority' => 'Urgent',
                'status' => 'Pending',
                'months_ago' => 0,
                'day' => 3,
                'resolved_days' => null,
                'remarks' => null,
                'responses' => [],
            ],
            [
                'seq' => 14,
                'customer' => 'sneha.kulkarni@example.com',
                'category' => 'Delivery & Shipping',
                'subject' => 'Courier marked order delivered without handing over',
                'description' => 'The status says delivered to reception, but our front desk did not sign for any package today.',
                'priority' => 'Urgent',
                'status' => 'In Progress',
                'months_ago' => 0,
                'day' => 6,
                'resolved_days' => null,
                'remarks' => 'Requested proof-of-delivery signature from courier.',
                'responses' => [
                    ['by' => 'Support Agent', 'days_after' => 0, 'msg' => 'Flagged this as urgent with our logistics partner and requested GPS drop-off confirmation.'],
                ],
            ],
            [
                'seq' => 15,
                'customer' => 'karthik.reddy@example.com',
                'category' => 'Product Quality',
                'subject' => 'Battery drains faster than advertised',
                'description' => 'After a full overnight charge, the device drops below 20% within three hours of light usage.',
                'priority' => 'Medium',
                'status' => 'Pending',
                'months_ago' => 0,
                'day' => 10,
                'resolved_days' => null,
                'remarks' => null,
                'responses' => [],
            ],
            [
                'seq' => 16,
                'customer' => 'maya.lin@example.com',
                'category' => 'Customer Service',
                'subject' => 'Chat agent disconnected mid-conversation',
                'description' => 'While troubleshooting a return label, the live chat ended abruptly without sending a transcript.',
                'priority' => 'Low',
                'status' => 'Pending',
                'months_ago' => 0,
                'day' => 14,
                'resolved_days' => null,
                'remarks' => null,
                'responses' => [],
            ],
            [
                'seq' => 17,
                'customer' => 'daniel.brooks@example.com',
                'category' => 'Billing & Payments',
                'subject' => 'Refund request outside 90-day window',
                'description' => 'Requesting a full refund for a seasonal add-on purchased over four months ago.',
                'priority' => 'Low',
                'status' => 'Rejected',
                'months_ago' => 0,
                'day' => 16,
                'resolved_days' => 1,
                'remarks' => 'Outside published 30-day refund policy.',
                'responses' => [
                    ['by' => 'System Admin', 'days_after' => 1, 'msg' => 'Per our refund terms, purchases older than 30 days are not eligible for refund. We offered a renewal credit instead.'],
                ],
            ],
            [
                'seq' => 18,
                'customer' => 'aarav.mehta@example.com',
                'category' => 'Technical Support',
                'subject' => 'Webhook retries failing with SSL warning',
                'description' => 'Our staging endpoint receives repeated delivery failures citing an untrusted certificate chain.',
                'priority' => 'Medium',
                'status' => 'Pending',
                'months_ago' => 0,
                'day' => min((int) now()->format('j'), 20),
                'resolved_days' => null,
                'remarks' => null,
                'responses' => [],
            ],
        ];

        foreach ($records as $item) {
            $customer = $customers->get($item['customer']);
            $category = $categories->get($item['category']);

            if (! $customer || ! $category) {
                continue;
            }

            $baseDate = now()->startOfMonth()->subMonths($item['months_ago']);
            $day = min($item['day'], $baseDate->daysInMonth);
            $complaintDate = $baseDate->copy()->day($day);

            if ($complaintDate->isFuture()) {
                $complaintDate = now();
            }

            $resolutionDate = $item['resolved_days'] !== null
                ? $complaintDate->copy()->addDays($item['resolved_days'])
                : null;

            $complaintNumber = sprintf('CMP-%s-%04d', $year, $item['seq']);

            $complaint = Complaint::updateOrCreate(
                ['complaint_number' => $complaintNumber],
                [
                    'customer_id' => $customer->id,
                    'category_id' => $category->id,
                    'subject' => $item['subject'],
                    'complaint_type' => $category->category_name,
                    'description' => $item['description'],
                    'priority' => $item['priority'],
                    'status' => $item['status'],
                    'complaint_date' => $complaintDate->toDateString(),
                    'resolution_date' => $resolutionDate?->toDateString(),
                    'remarks' => $item['remarks'],
                ]
            );

            if ($complaint->responses()->count() === 0) {
                foreach ($item['responses'] as $response) {
                    $responseDate = $complaintDate->copy()
                        ->addDays($response['days_after'])
                        ->setTime(10, 30);

                    if ($responseDate->isFuture()) {
                        $responseDate = now();
                    }

                    ComplaintResponse::create([
                        'complaint_id' => $complaint->id,
                        'response_message' => $response['msg'],
                        'responded_by' => $response['by'],
                        'response_date' => $responseDate,
                    ]);
                }
            }
        }
    }
}
