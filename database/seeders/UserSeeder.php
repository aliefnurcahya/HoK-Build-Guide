<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@hokbuild.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        $admin->assignRole('admin');

        // Create editor users
        $editor1 = User::create([
            'name' => 'Editor One',
            'username' => 'editor1',
            'email' => 'editor1@hokbuild.com', 
            'password' => Hash::make('password'),
            'role' => 'editor',
        ]);
        $editor1->assignRole('editor');

        $editor2 = User::create([
            'name' => 'Editor Two',
            'username' => 'editor2',
            'email' => 'editor2@hokbuild.com',
            'password' => Hash::make('password'),
            'role' => 'editor',
        ]);
        $editor2->assignRole('editor');

        // Create regular users
        $users = [
            ['name' => 'Gamer One', 'username' => 'gamer1', 'email' => 'gamer1@example.com'],
            ['name' => 'Gamer Two', 'username' => 'gamer2', 'email' => 'gamer2@example.com'],
            ['name' => 'Pro Player', 'username' => 'proplayer', 'email' => 'pro@example.com'],
            ['name' => 'Casual Gamer', 'username' => 'casual', 'email' => 'casual@example.com'],
            ['name' => 'HoK Master', 'username' => 'hokmaster', 'email' => 'master@example.com'],
            ['name' => 'Team Leader', 'username' => 'teamlead', 'email' => 'lead@example.com'],
            ['name' => 'Strategy Expert', 'username' => 'strategy', 'email' => 'strategy@example.com'],
            ['name' => 'Build Creator', 'username' => 'buildcreator', 'email' => 'creator@example.com'],
            ['name' => 'Meta Analyzer', 'username' => 'meta', 'email' => 'meta@example.com'],
            ['name' => 'Rank Climber', 'username' => 'climber', 'email' => 'climber@example.com'],
        ];

        foreach ($users as $userData) {
            $user = User::create([
                'name' => $userData['name'],
                'username' => $userData['username'],
                'email' => $userData['email'],
                'password' => Hash::make('password'),
                'role' => 'user',
            ]);
            $user->assignRole('user');
        }
    }
}
