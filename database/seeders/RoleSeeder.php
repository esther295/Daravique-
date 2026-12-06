<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::updateOrCreate(
            ['slug' => 'host'],
            [
                'name' => 'Host',
                'description' => 'Users who organise and manage events.',
            ]
        );

        Role::updateOrCreate(
            ['slug' => 'vendor'],
            [
                'name' => 'Vendor',
                'description' => 'Users who provide event-related services.',
            ]
        );

        Role::updateOrCreate(
            ['slug' => 'guest'],
            [
                'name' => 'Guest',
                'description' => 'Users who discover and attend events.',
            ]
        );

        Role::updateOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Admin',
                'description' => 'Users who manage and oversee the platform.',
            ]
        );
    }
}