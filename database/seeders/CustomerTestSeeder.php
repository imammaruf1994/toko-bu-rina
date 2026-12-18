<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerTestSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'customer@tokoburina.test'],
            [
                'name' => 'Customer Test',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );
    }
}
