<?php

namespace Database\Seeders;

use App\Models\Donation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * DonationSeeder
 * 
 * Seeds the database with sample donations.
 * 
 * @package Database\Seeders
 */
class DonationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $donations = [
            [
                'amount' => 5000.00,
                'donor_name' => 'John Smith',
                'description' => 'Monthly recurring donation for education programs.',
            ],
            [
                'amount' => 10000.00,
                'donor_name' => 'Sarah Johnson',
                'description' => 'One-time donation for health center construction.',
            ],
            [
                'amount' => 2500.00,
                'donor_name' => 'Michael Brown',
                'description' => 'Donation for clean water initiative.',
            ],
            [
                'amount' => 7500.00,
                'donor_name' => 'Emily Davis',
                'description' => 'Annual donation for food security project.',
            ],
            [
                'amount' => 15000.00,
                'donor_name' => 'David Wilson',
                'description' => 'Major donation for housing development project.',
            ],
        ];

        foreach ($donations as $donation) {
            Donation::create($donation);
        }
    }
}
