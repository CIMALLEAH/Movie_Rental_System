<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::firstOrCreate([
            'name' => 'admin'
        ], [
            'label' => 'Administrator'
        ]);

        $user = User::updateOrCreate(
            ['email' => 'mbalagtas@gmail.com'],
            [
                'name' => 'Michaella Balagtas',
                'password' => Hash::make('balagtas123'),
                'role_id' => $role->id,
            ]
        );

        $this->command->info('Admin user ensured: ' . $user->email);
    }
}
