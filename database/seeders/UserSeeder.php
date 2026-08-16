<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            [
                'email' => 'admin@gmail.com',
                'phone' => '+77021105742'
            ],
            [
                'first_name' => 'Admin',
                'last_name' => '',
                'password' => Hash::make('password1'),
                'email_verified_at' => now(),
            ]
        );
        if (! $admin->email_verified_at) {
            $admin->forceFill(['email_verified_at' => now()])->save();
        }
        $admin->assignRole('admin');

        // Default user for test
        $user = User::firstOrCreate(
            [
                'email' => 'user1@gmail.com',
                'phone' => '+77014872126'
            ],
            [
                'first_name' => 'User',
                'last_name' => '',
                'password' => Hash::make('password2'),
                'email_verified_at' => now(),
            ]
        );
        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }
        $user->assignRole('user');
    }
}
