<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            ['email' => 'admin@mail.com', 'name' => 'System Admin', 'role' => 'admin', 'password' => 'admin123'],
            ['email' => 'manager@mail.com', 'name' => 'Store Manager', 'role' => 'manager', 'password' => 'manager123'],
            ['email' => 'staff@mail.com', 'name' => 'Sales Staff', 'role' => 'staff', 'password' => 'staff123'],
            ['email' => 'accountant@mail.com', 'name' => 'Accountant', 'role' => 'accountant', 'password' => 'accountant123'],
            ['email' => 'technician@mail.com', 'name' => 'Technician', 'role' => 'technician', 'password' => 'technician123'],
        ];

        foreach ($accounts as $account) {
            $roleId = Role::where('name', $account['role'])->value('id');

            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'role_id' => $roleId,
                    'name' => $account['name'],
                    'phone' => '0900000000',
                    'address' => 'Ho Chi Minh City',
                    'password' => bcrypt($account['password']),
                    'is_active' => true,
                ]
            );
        }
    }
}
