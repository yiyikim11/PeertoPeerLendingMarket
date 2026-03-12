<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\BorrowerProfile;
use App\Models\LenderProfile;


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



        // Create additional random data
        $this->createRandomBorrowers();
        $this->createRandomLenders();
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
}
