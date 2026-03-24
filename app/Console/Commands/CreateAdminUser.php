<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create';
    protected $description = 'Create an admin user account';

    public function handle()
    {
        // Check if admin already exists
        $existingAdmin = User::where('email', 'admin@artisan.com')->first();
        
        if ($existingAdmin) {
            $existingAdmin->update([
                'role' => 'admin',
                'password' => Hash::make('Admin@123'),
                'status' => 'active'
            ]);
            $this->info('Admin user updated!');
        } else {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@artisan.com',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
                'phone' => '+1234567890',
                'status' => 'active',
                'email_verified_at' => now()
            ]);
            $this->info('Admin user created!');
        }
        
        $this->info('Email: admin@artisan.com');
        $this->info('Password: Admin@123');
        
        return Command::SUCCESS;
    }
}
