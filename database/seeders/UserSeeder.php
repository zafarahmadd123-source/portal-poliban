<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => config('portal.admin.name'),
                'email' => config('portal.admin.email'),
                'password' => config('portal.admin.password'),
                'role' => User::ROLE_ADMIN,
            ],
            [
                'name' => config('portal.editor.name'),
                'email' => config('portal.editor.email'),
                'password' => config('portal.editor.password'),
                'role' => User::ROLE_EDITOR,
            ],
        ];

        foreach ($accounts as $account) {
            if (empty($account['email']) || empty($account['password'])) {
                throw new RuntimeException('Kredensial akun awal belum diatur di .env.');
            }

            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'role' => $account['role'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
