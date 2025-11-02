<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::firstOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Agent user
        User::firstOrCreate([
            'email' => 'agent@example.com',
        ], [
            'name' => 'Agent',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);

        // Ensure requested user has admin access
        User::updateOrCreate([
            'email' => 'shanto@example.com',
        ], [
            'name' => 'Shanto',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        // Basic auto-reply rules
        \App\Models\AutoReplyRule::firstOrCreate([
            'keyword' => 'price',
        ], [
            'reply' => 'Our pricing varies per plan. Would you like details?',
            'enabled' => true,
        ]);
        \App\Models\AutoReplyRule::firstOrCreate([
            'keyword' => 'support',
        ], [
            'reply' => 'You can reach support 24/7. What issue are you facing?',
            'enabled' => true,
        ]);
        \App\Models\AutoReplyRule::firstOrCreate([
            'keyword' => 'refund',
        ], [
            'reply' => 'Refunds are available within 30 days. Can you share the order ID?',
            'enabled' => true,
        ]);

        // Demo chats and messages
        $this->call(DemoChatSeeder::class);
    }
}
