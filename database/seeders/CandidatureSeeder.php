<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Candidature;

class CandidatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'nico@test.com'],
            [
                'name' => 'Nicolas Test',
                'role' => 'admin',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
            ]
        );

        Candidature::factory(10)->create([
            'user_id' => $user->id
        ]);
    }
}
