<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@gmail.com',
                'password' => bcrypt('1'),
                'role_id' => 1,
                'borrowing_limit' => 20,
            ],
            [
                'name' => 'Elena Rostova (Librarian)',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('1'),
                'role_id' => 2,
                'borrowing_limit' => 15,
            ],
            [
                'name' => 'Clara Santos',
                'email' => 'user@gmail.com',
                'password' => bcrypt('1'),
                'role_id' => 3,
                'borrowing_limit' => 10,
            ],
            [
                'name' => 'Marcus Vance',
                'email' => 'marcus@cornelia.lib',
                'password' => bcrypt('password'),
                'role_id' => 3,
                'borrowing_limit' => 8,
            ],
            [
                'name' => 'Sora Takahashi',
                'email' => 'sora@cornelia.lib',
                'password' => bcrypt('password'),
                'role_id' => 3,
                'borrowing_limit' => 10,
            ],
            [
                'name' => 'Liam O\'Connor',
                'email' => 'liam@cornelia.lib',
                'password' => bcrypt('password'),
                'role_id' => 3,
                'borrowing_limit' => 6,
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                array_merge($user, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
