<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create an Admin
        $admin = \App\Models\User::create([
            'name' => 'System Admin',
            'email' => 'admin@example.com',
            'phone' => '0710000000',
            'role' => 'admin',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);

        // Create 10 Officers
        for ($i = 1; $i <= 10; $i++) {
            \App\Models\User::create([
                'name' => 'Officer ' . $i,
                'email' => 'officer' . $i . '@example.com',
                'phone' => '071' . str_pad($i, 7, '0', STR_PAD_LEFT),
                'role' => 'forest_officer',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]);
        }

        // Create 10 Companies
        for ($i = 1; $i <= 10; $i++) {
            $user = \App\Models\User::create([
                'name' => 'Company User ' . $i,
                'email' => 'company' . $i . '@example.com',
                'phone' => '077' . str_pad($i, 7, '0', STR_PAD_LEFT),
                'role' => 'company',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]);

            \App\Models\Company::create([
                'user_id' => $user->id,
                'company_name' => 'Timber Co ' . $i,
                'registration_number' => 'REG-' . rand(1000, 9999) . '-' . $i,
                'address' => 'Colombo ' . $i,
                'contact_person' => 'Manager ' . $i,
                'contact_phone' => '077' . str_pad($i, 7, '0', STR_PAD_LEFT),
                'approval_status' => 'approved',
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ]);
        }
    }
}
