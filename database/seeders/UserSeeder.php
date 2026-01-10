<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@laundry.com'],
            ['name' => 'Admin', 'password' => Hash::make('admin123'), 'role' => 'admin']
        );
        Wallet::firstOrCreate(['user_id' => $admin->id], ['balance' => 0]);

        $user = User::firstOrCreate(
            ['email' => 'user@laundry.com'],
            ['name' => 'User', 'password' => Hash::make('user123'), 'role' => 'user']
        );
        Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 50000]); // contoh saldo
    }
}
