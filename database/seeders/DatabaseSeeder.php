<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\BorrowerProfile;
use App\Models\LenderProfile;
use App\Models\LoanRequest;
use App\Models\Loan;
use App\Models\LoanPayment;
use App\Models\LoanPackage;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Super Admin
        // User::create([
        //     'firstname' => 'Super',
        //     'lastname' => 'Admin',
        //     'email' => 'admin@example.com',
        //     'password' => Hash::make('password'),
        //     'role' => 'admin',
        // ]);

        // Borrower user
        $borrowerUser = User::create([
            'firstname' => 'Riri',
            'lastname' => 'Borrower',
            'email' => 'riri@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'borrower',
        ]);

        // Riri Profile
        $borrowerProfile = BorrowerProfile::create([
            'user_id' => $borrowerUser->id,
            'occupation' => 'Software Developer',
            'salary_range' => '$5k-$10k',
            'phone_number' => '085694900',
            'address' => '123 Main St, City',
            'telegram' => '@demo_borrower',
            'id_card' => 'id_cards/demo.jpg',
            'bank_statement' => 'bank_statements/demo.pdf',
            'facebook' => 'https://facebook.com/demo.borrower',
            'profile_pic' => 'profiles/borrower.jpg',
        ]);

        // Lender user 
        $lenderUser = User::create([
            'firstname' => 'Yuki',
            'lastname' => 'Lender',
            'email' => 'yuki@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'lender',
        ]);

        $lenderProfile = LenderProfile::create([
            'user_id' => $lenderUser->id,
            'occupation' => 'Financial Advisor',
            'salary_range' => 'Above $10k',
            'address' => '456 Investment Ave, Finance District',
            'phone_number' => '087654321',
            'id_card' => 'id_cards/demo_lender.jpg',
            'profile_pic' => 'profiles/lender.jpg',
        ]);


        // Loan request for borrower riri
        $loanRequest1 = LoanRequest::create([
            'borrower_profile_id' => $borrowerProfile->id,
            'loan_name' => 'Business Expansion Loan',
            'amount' => 250000,
            'interest_rate' => 5,
            'duration' => 36,
            'purpose' => 'Start a business',
            'status' => 'approved',
        ]);

        $loanRequest2 = LoanRequest::create([
            'borrower_profile_id' => $borrowerProfile->id,
            'loan_name' => 'Car Loan',
            'amount' => 25000,
            'interest_rate' => 3,
            'duration' => 24,
            'purpose' => 'Buy a new car',
            'status' => 'pending',
        ]);

        // Active loan (Loan) from the approved loan request
        $loan = Loan::create([
            'loan_request_id' => $loanRequest1->id,
            'borrower_profile_id' => $borrowerProfile->id,
            'lender_profile_id' => $lenderProfile->id,
            'loan_name' => $loanRequest1->loan_name,
            'amount' => $loanRequest1->amount,
            'interest_rate' => $loanRequest1->interest_rate,
            'duration' => $loanRequest1->duration,
            'payment_frequency' => 'monthly',
            'start_date' => now(),
            'end_date' => now()->addMonths($loanRequest1->duration),
            'status' => 'active',
        ]);

        // Loan payment for the active loan
        $monthlyAmount = $loan->amount / $loan->duration;
        $monthlyInterest = $monthlyAmount * ($loan->interest_rate / 100);
        $totalMonthlyPayment = $monthlyAmount + $monthlyInterest;

        // Create past payments (paid)
        for ($i = 1; $i <= 3; $i++) {
            LoanPayment::create([
                'loan_id' => $loan->id,
                'amount' => $totalMonthlyPayment,
                'principal' => $monthlyAmount,
                'interest' => $monthlyInterest,
                'due_date' => now()->subMonths(3 - $i + 1)->startOfMonth(),
                'payment_date' => now()->subMonths(3 - $i + 1)->addDays(rand(5, 15)),
                'status' => 'paid',
            ]);
        }

        // Create current payment (pending)
        LoanPayment::create([
            'loan_id' => $loan->id,
            'amount' => $totalMonthlyPayment,
            'principal' => $monthlyAmount,
            'interest' => $monthlyInterest,
            'due_date' => now()->startOfMonth()->addDays(15),
            'payment_date' => null,
            'status' => 'pending',
        ]);

        // Create future payments (pending)
        for ($i = 1; $i <= 3; $i++) {
            LoanPayment::create([
                'loan_id' => $loan->id,
                'amount' => $totalMonthlyPayment,
                'principal' => $monthlyAmount,
                'interest' => $monthlyInterest,
                'due_date' => now()->addMonths($i)->startOfMonth()->addDays(15),
                'payment_date' => null,
                'status' => 'pending',
            ]);
        }

        // Create additional random data
        $this->createRandomBorrowers();
        $this->createRandomLenders();
        $this->createRandomLoans();
        $this->createLoanPackages();
    }


    private function createRandomBorrowers()
    {
        for ($i = 0; $i < 5; $i++) {
            $user = User::create([
                'firstname' => fake()->firstName,
                'lastname' => fake()->lastName,
                'email' => fake()->unique()->safeEmail,
                'password' => Hash::make('password'),
                'role' => 'borrower',
            ]);

            BorrowerProfile::create([
                'user_id' => $user->id,
                'occupation' => fake()->jobTitle,
                'salary_range' => fake()->randomElement(['$1k-$3k', '$3k-$5k', '$5k-$10k', 'Above $10k']),
                'phone_number' => fake()->phoneNumber,
                'address' => fake()->address,
                'telegram' => '@' . fake()->userName,
                'id_card' => 'id_cards/default.jpg',
                'bank_statement' => 'bank_statements/default.pdf',
                'facebook' => fake()->url,
                'profile_pic' => null,
            ]);
        }
    }

    private function createRandomLenders()
    {
        for ($i = 0; $i < 5; $i++) {
            $user = User::create([
                'firstname' => fake()->firstName,
                'lastname' => fake()->lastName,
                'email' => fake()->unique()->safeEmail,
                'password' => Hash::make('password'),
                'role' => 'lender',
            ]);

            LenderProfile::create([
                'user_id' => $user->id,
                'occupation' => fake()->jobTitle,
                'salary_range' => fake()->randomElement(['$1k-$3k', '$3k-$5k', '$5k-$10k', 'Above $10k']),
                'address' => fake()->address,
                'phone_number' => fake()->phoneNumber,
                'id_card' => 'id_cards/default.jpg',
                'profile_pic' => null,
            ]);
        }
    }

    private function createRandomLoans()
    {
        $borrowerProfiles = BorrowerProfile::all();
        $lenderProfiles = LenderProfile::all();

        for ($i = 0; $i < 10; $i++) {
            $borrowerProfile = $borrowerProfiles->random();
            $lenderProfile = $lenderProfiles->random();

            $loanRequest = LoanRequest::create([
                'borrower_profile_id' => $borrowerProfile->id,
                'loan_name' => fake()->randomElement(['Car Loan', 'Home Renovation', 'Business Expansion', 'Education', 'Medical Expenses']),
                'amount' => fake()->numberBetween(1000, 50000),
                'interest_rate' => fake()->randomFloat(2, 3, 15),
                'duration' => fake()->randomElement([6, 12, 24, 36, 48]),
                'purpose' => fake()->paragraph,
                'status' => 'approved',
            ]);

            $loan = Loan::create([
                'loan_request_id' => $loanRequest->id,
                'borrower_profile_id' => $borrowerProfile->id,
                'lender_profile_id' => $lenderProfile->id,
                'loan_name' => $loanRequest->loan_name,
                'amount' => $loanRequest->amount,
                'interest_rate' => $loanRequest->interest_rate,
                'duration' => $loanRequest->duration,
                'payment_frequency' => fake()->randomElement(['weekly', 'biweekly', 'monthly']),
                'start_date' => now()->subMonths(rand(1, 6)),
                'end_date' => now()->addMonths($loanRequest->duration),
                'status' => 'active',
            ]);

            $this->createLoanPayments($loan);
        }
    }

    private function createLoanPayments($loan)
    {
        $paymentCount = match ($loan->payment_frequency) {
            'weekly' => $loan->duration * 4,
            'biweekly' => $loan->duration * 2,
            'monthly' => $loan->duration,
            default => $loan->duration,
        };

        $principalPerPayment = $loan->amount / $paymentCount;
        $interestPerPayment = ($principalPerPayment * $loan->interest_rate) / 100;
        $amountPerPayment = $principalPerPayment + $interestPerPayment;

        $startDate = $loan->start_date;
        for ($i = 0; $i < $paymentCount; $i++) {
            $dueDate = match ($loan->payment_frequency) {
                'weekly' => (clone $startDate)->addWeeks($i),
                'biweekly' => (clone $startDate)->addWeeks($i * 2),
                'monthly' => (clone $startDate)->addMonths($i),
                default => (clone $startDate)->addMonths($i),
            };

            $isPaid = $dueDate->isPast();
            $status = $isPaid ? 'paid' : 'pending';
            $paymentDate = $isPaid ? $dueDate->copy()->subDays(rand(0, 5)) : null;

            LoanPayment::create([
                'loan_id' => $loan->id,
                'amount' => $amountPerPayment,
                'principal' => $principalPerPayment,
                'interest' => $interestPerPayment,
                'due_date' => $dueDate,
                'payment_date' => $paymentDate,
                'status' => $status,
            ]);
        }
    }

    private function createLoanPackages()
    {
        $lenderProfiles = LenderProfile::all();

        foreach ($lenderProfiles as $lenderProfile) {
            $numPackages = rand(1, 3); // Each lender creates 1-3 packages

            for ($i = 0; $i < $numPackages; $i++) {
                LoanPackage::create([
                    'lender_id' => $lenderProfile->id,
                    'amount' => fake()->randomFloat(2, 1000, 100000),
                    'interest_rate' => fake()->randomFloat(2, 3, 15),
                    'duration' => fake()->randomElement([6, 12, 24, 36, 48]),
                    'name' => fake()->randomElement([
                        'Personal Loan',
                        'Home Loan',
                        'Auto Loan',
                        'Business Expansion',
                        'Education Loan',
                        'Wedding Expenses',
                        'Medical Expenses',
                        'Debt Consolidation'
                    ]),
                    'description' => fake()->paragraph(),
                ]);
            }
        }
    }
}
