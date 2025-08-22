<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();

        foreach (range(1, 20) as $i) {
            Payment::create([
                'user_id' => $users->random()->id,
                'gateway' => 'gateway1',
                'gateway_payment_id' => $i,
                'status' => $this->getRandomStatus('gateway1'),
                'amount' => rand(100, 10000),
                'amount_paid' => rand(0, 10000),
                'status_changed_at' => now()
            ]);
        }

        foreach (range(1, 80) as $i) {
            Payment::create([
                'user_id' => $users->random()->id,
                'gateway' => 'gateway2',
                'gateway_payment_id' => $i,
                'status' => $this->getRandomStatus('gateway2'),
                'amount' => rand(100, 10000),
                'amount_paid' => rand(0, 10000),
                'status_changed_at' => now()
            ]);
        }
    }

    private function getRandomStatus($gateway)
    {
        return Payment::$statusesMap[$gateway][array_rand(Payment::$statusesMap[$gateway])];
    }
}