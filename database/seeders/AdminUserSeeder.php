<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the administrator account.
     *
     * @return void
     */
    public function run()
    {
        $email = env('ADMIN_EMAIL', 'king@wealthcreationtunnel.com');
        $password = env('ADMIN_PASSWORD', 'Admin@123456');

        User::updateOrCreate(
            ['email' => $email],
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'job_title' => 'Administrator',
                'phone_number' => '0000000000',
                'password' => Hash::make($password),
                'is_admin' => true,
            ]
        );
    }
}
