<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\LenderProfile;
use App\Models\Loan;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@quickloan.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+265 999 000 001',
            'is_verified' => true,
            'verified_at' => now(),
            'trust_score' => 100,
        ]);

        // Create Sample Lenders (with empty profiles)
        $lender1 = User::create([
            'name' => 'Jane Lender',
            'email' => 'lender1@quickloan.com',
            'password' => Hash::make('password'),
            'role' => 'lender',
            'phone' => '+265 999 111 001',
            'is_verified' => true,
            'verified_at' => now(),
            'trust_score' => 95,
            'lender_balance' => 5000000,
        ]);

        LenderProfile::create([
            'user_id' => $lender1->id,
            'minimum_loan_amount' => 175000,
            'maximum_loan_amount' => 5000000,
            'default_interest_rate' => 7.5,
            'minimum_trust_score' => 60,
            'total_lent' => 0,
            'total_earned' => 0,
            'active_loans' => 0,
            'completed_loans' => 0,
            'average_rating' => 0,
            'total_reviews' => 0,
            'is_active' => true,
            'bio' => 'Experienced lender offering competitive rates for your financial needs.',
        ]);

        $lender2 = User::create([
            'name' => 'Michael Finance',
            'email' => 'lender2@quickloan.com',
            'password' => Hash::make('password'),
            'role' => 'lender',
            'phone' => '+265 999 222 002',
            'is_verified' => true,
            'verified_at' => now(),
            'trust_score' => 92,
            'lender_balance' => 8000000,
        ]);

        LenderProfile::create([
            'user_id' => $lender2->id,
            'minimum_loan_amount' => 200000,
            'maximum_loan_amount' => 8000000,
            'default_interest_rate' => 8.0,
            'minimum_trust_score' => 50,
            'total_lent' => 0,
            'total_earned' => 0,
            'active_loans' => 0,
            'completed_loans' => 0,
            'average_rating' => 0,
            'total_reviews' => 0,
            'is_active' => true,
            'bio' => 'Professional lender offering flexible terms and quick approval.',
        ]);

        $lender3 = User::create([
            'name' => 'Sarah Capital',
            'email' => 'lender3@quickloan.com',
            'password' => Hash::make('password'),
            'role' => 'lender',
            'phone' => '+265 999 333 003',
            'is_verified' => true,
            'verified_at' => now(),
            'trust_score' => 88,
            'lender_balance' => 3000000,
        ]);

        LenderProfile::create([
            'user_id' => $lender3->id,
            'minimum_loan_amount' => 175000,
            'maximum_loan_amount' => 3000000,
            'default_interest_rate' => 9.0,
            'minimum_trust_score' => 40,
            'total_lent' => 0,
            'total_earned' => 0,
            'active_loans' => 0,
            'completed_loans' => 0,
            'average_rating' => 0,
            'total_reviews' => 0,
            'is_active' => true,
            'bio' => 'Flexible lender specializing in emergency loans and education financing.',
        ]);

        // Create Sample Borrowers (with no loan history)
        $borrower1 = User::create([
            'name' => 'John Borrower',
            'email' => 'borrower1@quickloan.com',
            'password' => Hash::make('password'),
            'role' => 'borrower',
            'phone' => '+265 999 444 004',
            'is_verified' => true,
            'verified_at' => now(),
            'trust_score' => 75,
            'balance' => 0,
            'total_loans' => 0,
            'successful_repayments' => 0,
        ]);

        $borrower2 = User::create([
            'name' => 'Mary Student',
            'email' => 'borrower2@quickloan.com',
            'password' => Hash::make('password'),
            'role' => 'borrower',
            'phone' => '+265 999 555 005',
            'is_verified' => true,
            'verified_at' => now(),
            'trust_score' => 65,
            'balance' => 0,
            'total_loans' => 0,
            'successful_repayments' => 0,
        ]);

        // NO LOANS CREATED - Clean database!

        $this->command->info('Demo data seeded successfully!');
        $this->command->info('');
        $this->command->info('Login Credentials:');
        $this->command->info('Admin: admin@quickloan.com / password');
        $this->command->info('Lender 1: lender1@quickloan.com / password');
        $this->command->info('Lender 2: lender2@quickloan.com / password');
        $this->command->info('Lender 3: lender3@quickloan.com / password');
        $this->command->info('Borrower 1: borrower1@quickloan.com / password');
        $this->command->info('Borrower 2: borrower2@quickloan.com / password');
        $this->command->info('');
        $this->command->info('Note: No loans have been created. Database is clean!');
    }
}
