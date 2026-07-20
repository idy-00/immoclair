<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    private function make(array $data): User
    {
        // forceCreate bypasses guarded — safe in seeders only
        return User::forceCreate(array_merge([
            'phone_verified' => true,
            'email_verified_at' => now(),
        ], $data));
    }

    public function run(): void
    {
        $this->make([
            'name' => 'Admin ImmoClair',
            'email' => 'admin@immoclair.sn',
            'password' => Hash::make('password'),
            'phone' => '+221771234567',
            'role' => 'admin',
            'status' => 'verified',
            'city' => 'Dakar',
        ]);

        $this->make([
            'name' => 'Fatou Diallo',
            'email' => 'verifier@immoclair.sn',
            'password' => Hash::make('password'),
            'phone' => '+221779876543',
            'role' => 'verifier',
            'status' => 'verified',
            'city' => 'Dakar',
        ]);

        $this->make([
            'name' => 'Ibrahima Bâ',
            'email' => 'promoteur@test.sn',
            'password' => Hash::make('password'),
            'phone' => '+221785001122',
            'role' => 'seller',
            'seller_type' => 'promoteur',
            'status' => 'verified',
            'company_name' => 'Dakar Immobilier SA',
            'city' => 'Dakar',
            'verified_at' => now(),
        ]);

        $this->make([
            'name' => 'Mariama Sow',
            'email' => 'agence@test.sn',
            'password' => Hash::make('password'),
            'phone' => '+221776543210',
            'role' => 'seller',
            'seller_type' => 'agence',
            'status' => 'verified',
            'company_name' => 'Sow & Associés Immobilier',
            'city' => 'Dakar',
            'verified_at' => now(),
        ]);

        $this->make([
            'name' => 'Oumar Diagne',
            'email' => 'particulier@test.sn',
            'password' => Hash::make('password'),
            'phone' => '+221773334455',
            'role' => 'seller',
            'seller_type' => 'particulier',
            'status' => 'verified',
            'city' => 'Thiès',
            'verified_at' => now(),
        ]);

        $this->make([
            'name' => 'Aminata Fall',
            'email' => 'mandataire@test.sn',
            'password' => Hash::make('password'),
            'phone' => '+221701122334',
            'role' => 'seller',
            'seller_type' => 'mandataire',
            'status' => 'pending',
            'city' => 'Dakar',
        ]);

        $this->make([
            'name' => 'Moussa Ndiaye',
            'email' => 'heritier@test.sn',
            'password' => Hash::make('password'),
            'phone' => '+221775566778',
            'role' => 'seller',
            'seller_type' => 'heritier',
            'status' => 'pending',
            'city' => 'Saint-Louis',
        ]);

        $this->make([
            'name' => 'Cheikh Mbaye',
            'email' => 'acheteur@test.sn',
            'password' => Hash::make('password'),
            'phone' => '+221786677889',
            'role' => 'buyer',
            'status' => 'verified',
            'city' => 'Dakar',
        ]);

        $this->make([
            'name' => 'Rokhaya Diop',
            'email' => 'diaspora@test.sn',
            'password' => Hash::make('password'),
            'phone' => '+33612345678',
            'role' => 'buyer',
            'status' => 'verified',
            'city' => 'Paris',
        ]);

        $this->make([
            'name' => 'Me Abdoulaye Gaye',
            'email' => 'notaire@test.sn',
            'password' => Hash::make('password'),
            'phone' => '+221771122334',
            'role' => 'partner',
            'status' => 'verified',
            'company_name' => 'Étude Notariale Gaye',
            'city' => 'Dakar',
        ]);
    }
}
