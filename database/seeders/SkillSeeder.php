<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            ['name' => 'Carpenter', 'category' => 'Construction', 'description' => 'Working with wood to build and repair structures.'],
            ['name' => 'Plumber', 'category' => 'Maintenance', 'description' => 'Installing and repairing pipes and plumbing systems.'],
            ['name' => 'Electrician', 'category' => 'Maintenance', 'description' => 'Installing and maintaining electrical systems.'],
            ['name' => 'Tailor', 'category' => 'Fashion', 'description' => 'Designing, making, and altering clothes.'],
            ['name' => 'Painter', 'category' => 'Renovation', 'description' => 'Painting buildings and structures.'],
            ['name' => 'Mechanic', 'category' => 'Automotive', 'description' => 'Repairing and maintaining machinery and vehicles.'],
            ['name' => 'Mason', 'category' => 'Construction', 'description' => 'Building structures from individual units like stone or brick.'],
            ['name' => 'Welder', 'category' => 'Construction', 'description' => 'Joining metal parts using high heat.'],
        ];

        foreach ($skills as $skill) {
            $skill['slug'] = \Illuminate\Support\Str::slug($skill['name']);
            Skill::updateOrCreate(['name' => $skill['name']], $skill);
        }
    }
}
