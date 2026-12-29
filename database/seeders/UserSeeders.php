<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class UserSeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'nama'     => 'Administrator',
                'role'     => 'admin',
                'name'     => 'Administrator',
                'email'    => 'admin@example.test',
            ],
            [
                'username' => 'budi',
                'password' => Hash::make('budi123'),
                'nama'     => 'Budi Santoso',
                'role'     => 'user',
                'name'     => 'Budi Santoso',
                'email'    => 'budi@example.test',
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['username' => $user['username']],
                $user
            );
        }
    }
}
