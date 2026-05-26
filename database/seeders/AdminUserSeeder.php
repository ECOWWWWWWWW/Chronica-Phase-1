<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'fname' => 'System',
                'lname' => 'Admin',
                'gender' => 'N/A',
                'role' => 'admin',
                'password' => Hash::make('12345678'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'james.ja395@gmail.com'],
            [
                'fname' => 'Jems',
                'lname' => 'KINO',
                'gender' => 'N/A',
                'role' => 'teacher',
                'teaching_level' => 'junior_high',
                'password' => Hash::make('12345678'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'ten@ten.coms'],
            [
                'fname' => 'Ten',
                'lname' => 'Ten',
                'gender' => 'N/A',
                'role' => 'school_head',
                'password' => Hash::make('12345678'),
            ]
        );
    }
}
