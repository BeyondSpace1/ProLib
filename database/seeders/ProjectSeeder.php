<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = \App\Models\User::first()->id;

        \App\Models\Project::create([
            'user_id' => $userId,
            'title' => 'Expense Tracker Pro',
            'description' => 'A comprehensive expense tracking application with detailed analytics, budget management, and multi-currency support. Features include automated expense categorization and monthly reports.',
            'student_name' => 'Rahul Sharma',
            'student_contact' => 'rahul.sharma@example.edu',
            'github_url' => 'https://github.com/rahul/expense-tracker',
            'demo_url' => 'https://expense-pro.test',
            'tech_stack' => ['PHP', 'Laravel', 'Tailwind CSS', 'Alpine.js', 'SQLite'],
            'image_url' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=800&q=80',
        ]);

        \App\Models\Project::create([
            'user_id' => $userId,
            'title' => 'SubTrackr',
            'description' => 'A subscription management platform that helps users keep track of their recurring payments. It provides notifications before renewals and helps identify unused subscriptions.',
            'student_name' => 'Priya Patel',
            'student_contact' => 'priya.patel@example.edu',
            'github_url' => 'https://github.com/priya/subtrackr',
            'demo_url' => 'https://subtrackr.test',
            'tech_stack' => ['Laravel', 'Livewire', 'PostgreSQL', 'Stripe API'],
            'image_url' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80',
        ]);

        \App\Models\Project::create([
            'user_id' => $userId,
            'title' => 'AI Art Studio',
            'description' => 'A creative platform utilizing Stable Diffusion to generate unique artwork from text prompts. Includes a gallery for users to showcase their AI-generated masterpieces.',
            'student_name' => 'Amit Kumar',
            'student_contact' => 'amit.kumar@example.edu',
            'github_url' => 'https://github.com/amit/ai-art-studio',
            'demo_url' => 'https://ai-art.test',
            'tech_stack' => ['Python', 'FastAPI', 'React', 'Stable Diffusion', 'Redis'],
            'image_url' => 'https://images.unsplash.com/photo-1675271591211-126ad5cc0625?auto=format&fit=crop&w=800&q=80',
        ]);

        \App\Models\Project::create([
            'user_id' => $userId,
            'title' => 'SmartHome Connect',
            'description' => 'An IoT dashboard for monitoring and controlling smart home devices. Supports temperature sensors, smart lighting, and security cameras with real-time updates.',
            'student_name' => 'Sneha Gupta',
            'student_contact' => 'sneha.gupta@example.edu',
            'github_url' => 'https://github.com/sneha/smarthome-connect',
            'demo_url' => 'https://smarthome.test',
            'tech_stack' => ['Node.js', 'MQTT', 'Vue.js', 'MongoDB', 'ESP32'],
            'image_url' => 'https://images.unsplash.com/photo-1558002038-103792e01024?auto=format&fit=crop&w=800&q=80',
        ]);
    }
}
