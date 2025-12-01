<?php

namespace Database\Seeders;

use App\Models\Skill;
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
        // Create skills with various states
        Skill::factory()
            ->count(15)
            ->active()
            ->create();
        
        Skill::factory()
            ->count(5)
            ->inactive()
            ->create();
        
        Skill::factory()
            ->count(3)
            ->archived()
            ->create();
        
        Skill::factory()
            ->count(10)
            ->technical()
            ->create();
        
        $this->command->info('Created ' . Skill::count() . ' skills successfully!');
    }
}

