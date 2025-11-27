<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{

    public function run()
    {
        // SAMO TRAŽENE PERMISIJE
        $permissions = [
            ['name' => 'user-management'],
            ['name' => 'import orders'],
            ['name' => 'import products'],
            ['name' => 'import customers'],
        ];

        foreach ($permissions as $permissionData) {
            Permission::create($permissionData);
        }
        // Kreiraj admin usera
        $admin = User::create([
            'name' => 'Super Admin',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Dodeli SVE permisije adminu
        $admin->permissions()->sync(Permission::pluck('id'));

        // Kreiraj regular usera samo sa import orders
        $user = User::create([
            'name' => 'Regular User',
            'username' => 'user',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
        ]);

        // Dodeli samo import orders
        $user->assignPermission('import orders');

        $this->command->info('Admin user created:');
        $this->command->info('Username: admin | Password: password');
        $this->command->info('Regular user created:');
        $this->command->info('Username: user | Password: password');
    }
}
