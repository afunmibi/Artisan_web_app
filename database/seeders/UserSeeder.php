<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Artisan;
use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Admin
        User::firstOrCreate(
            ['email' => 'admin@artisan.ng'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
                'phone' => '+2348000000001',
                'profile_image' => 'https://ui-avatars.com/api/?name=Super+Admin&background=random',
            ]
        );

        // 2. Create Artisans
        $skills = Skill::all();
        $locations = ['Abeokuta', 'Ikeja', 'Ibadan', 'Lagos', 'Ilorin'];
        $specialties = ['Carpenter', 'Plumber', 'Electrician', 'Tailor', 'Painter', 'Mechanic', 'Mason', 'Welder'];

        if ($skills->isEmpty()) {
            $this->command->warn('No skills found. Please run SkillSeeder first.');
            return;
        }

        for ($i = 1; $i <= 5; $i++) {
            $name = "Artisan User {$i}";
            $user = User::firstOrCreate(
                ['email' => "artisan{$i}@example.com"],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'role' => 'artisan',
                    'status' => 'active',
                    'phone' => '+234800000010' . $i,
                    'profile_image' => "https://i.pravatar.cc/150?img=" . ($i + 10),
                ]
            );

            $artisan = Artisan::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'business_name' => $specialties[$i-1] . " Pro services",
                    'location' => $locations[array_rand($locations)],
                    'bio' => "Professional {$specialties[$i-1]} with years of experience. Committed to quality service and customer satisfaction.",
                    'status' => 'approved',
                    'nin_verified' => true,
                    'phone_verified' => true,
                    'average_rating' => rand(35, 50) / 10,
                    'reviews_count' => rand(5, 50),
                    'hourly_rate' => rand(2000, 5000),
                    'years_of_experience' => rand(3, 15),
                ]
            );

            // Attach random skills to artisan
            $randomSkills = $skills->random(rand(1, 3));
            foreach ($randomSkills as $skill) {
                if (!$artisan->skills()->where('skill_id', $skill->id)->exists()) {
                    $artisan->skills()->attach($skill->id, [
                        'price_per_service' => rand(2000, 10000),
                        'experience_years' => rand(2, 15),
                        'description' => "Expert in $skill->name services.",
                        'is_active' => true,
                    ]);
                }
            }
        }

        // 3. Create Customers
        for ($i = 1; $i <= 5; $i++) {
            User::firstOrCreate(
                ['email' => "customer{$i}@example.com"],
                [
                    'name' => "Customer User {$i}",
                    'password' => Hash::make('password'),
                    'role' => 'customer',
                    'status' => 'active',
                    'phone' => '+234800000020' . $i,
                    'profile_image' => "https://i.pravatar.cc/150?img=" . ($i + 30),
                ]
            );
        }
    }
}
