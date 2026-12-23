<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Olivia Bennett',
                'company' => 'Northstar Studio',
                'email' => 'olivia@northstar.example',
                'phone' => '+1 202 555 0101',
                'address' => 'New York, USA',
                'status' => 'active',
                'notes' => 'Interested in a long-term service partnership.',
            ],
            [
                'name' => 'James Carter',
                'company' => 'BrightPath Consulting',
                'email' => 'james@brightpath.example',
                'phone' => '+1 202 555 0102',
                'address' => 'Chicago, USA',
                'status' => 'active',
                'notes' => 'Requested a project proposal.',
            ],
            [
                'name' => 'Sophia Martinez',
                'company' => 'GreenLeaf Solutions',
                'email' => 'sophia@greenleaf.example',
                'phone' => '+1 202 555 0103',
                'address' => 'Austin, USA',
                'status' => 'inactive',
                'notes' => 'Follow up next quarter.',
            ],
            [
                'name' => 'Daniel Wilson',
                'company' => 'Vertex Digital',
                'email' => 'daniel@vertex.example',
                'phone' => '+1 202 555 0104',
                'address' => 'London, UK',
                'status' => 'active',
                'notes' => 'Interested in digital transformation services.',
            ],
            [
                'name' => 'Emma Thompson',
                'company' => 'BlueOak Technologies',
                'email' => 'emma@blueoak.example',
                'phone' => '+1 202 555 0105',
                'address' => 'Berlin, Germany',
                'status' => 'active',
                'notes' => 'Asked for a product demonstration.',
            ],
        ];

        foreach ($customers as $data) {
            $customer = Customer::updateOrCreate(
                ['email' => $data['email']],
                $data
            );

            $followUp = match ($data['email']) {
                'olivia@northstar.example' => [
                    'type' => 'email',
                    'description' => 'Send introductory proposal',
                    'follow_up_at' => now()->addDay(),
                    'status' => 'pending',
                ],
                'james@brightpath.example' => [
                    'type' => 'call',
                    'description' => 'Schedule discovery call',
                    'follow_up_at' => now()->addDays(2),
                    'status' => 'pending',
                ],
                'sophia@greenleaf.example' => [
                    'type' => 'note',
                    'description' => 'Previous discussion completed',
                    'follow_up_at' => now()->subDay(),
                    'status' => 'completed',
                ],
                'daniel@vertex.example' => [
                    'type' => 'meeting',
                    'description' => 'Discuss project requirements',
                    'follow_up_at' => now()->addDays(3),
                    'status' => 'pending',
                ],
                default => [
                    'type' => 'email',
                    'description' => 'Send product demo information',
                    'follow_up_at' => now()->addDays(4),
                    'status' => 'pending',
                ],
            };

            $customer->followUps()->updateOrCreate(
                ['description' => $followUp['description']],
                $followUp
            );
        }
    }
}