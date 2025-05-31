<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run()
    {
        $customers = [
            [
                'name' => 'Customer 1',
                'email' => 'customer1@example.com',
                'phone' => '081234567890',
                'address' => 'Jl. Customer No. 1',
                'status' => 'active'
            ],
            [
                'name' => 'Customer 2',
                'email' => 'customer2@example.com',
                'phone' => '082345678901',
                'address' => 'Jl. Customer No. 2',
                'status' => 'active'
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}