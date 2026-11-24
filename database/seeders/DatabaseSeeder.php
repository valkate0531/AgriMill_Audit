<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::firstOrCreate(
            ['email' => 'owner@gloriaricemill.ph'],
            [
                'name' => 'Vernie V. Garcia',
                'password' => Hash::make('AgriM!ll#Own2026'),
                'role' => 'mill_owner',
                'is_active' => true,
                'phone' => '+63 912 345 6789',
            ]
        );

        $supervisor = User::firstOrCreate(
            ['email' => 'supervisor@gloriaricemill.ph'],
            [
                'name' => 'Emma Garcia',
                'password' => Hash::make('AgriM!ll#Sup2026'),
                'role' => 'mill_supervisor',
                'is_active' => true,
                'phone' => '+63 917 234 5678',
            ]
        );

        $clerk = User::firstOrCreate(
            ['email' => 'clerk@gloriaricemill.ph'],
            [
                'name' => 'Reynaldo V. Garcia',
                'password' => Hash::make('AgriM!ll#Clk2026'),
                'role' => 'scale_clerk',
                'is_active' => true,
                'phone' => '+63 922 345 6780',
            ]
        );

        AuditLog::factory(10)->recycle($owner)->create();
        AuditLog::factory(8)->recycle($supervisor)->create();
        AuditLog::factory(7)->recycle($clerk)->create();
    }
}
