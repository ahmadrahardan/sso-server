<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CreateDummyUser extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Rahardan',
                'email' => 'rahardan@gmail.com',
                'password' => Hash::make('password')
            ],
            [
                'name' => 'Almas',
                'email' => 'almas@gmail.com',
                'password' => Hash::make('password')
            ],
        ];
        User::query()->insert($users);
        $this->command->info('Dummy users created successfully.');
    }
}
