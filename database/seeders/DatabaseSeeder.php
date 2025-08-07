<?php

/**
 * Database Seeder
 * 
 * @author R.A.D (Roldhan A Dasalla)
 * @email admin@rad-softwares.com
 */

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 1 admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@rad-softwares.com'],
            [
                'name' => 'Admin User',
                'email' => 'admin@rad-softwares.com',
                'password' => Hash::make('Passw0rd123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Create 3 regular users
        $users = [];
        $userNames = ['John Smith', 'Sarah Johnson', 'Michael Brown'];
        $userEmails = ['john@rad-softwares.com', 'sarah@rad-softwares.com', 'michael@rad-softwares.com'];

        for ($i = 0; $i < 3; $i++) {
            $user = User::firstOrCreate(
                ['email' => $userEmails[$i]],
                [
                    'name' => $userNames[$i],
                    'email' => $userEmails[$i],
                    'password' => Hash::make('Passw0rd123'),
                    'role' => 'user',
                    'email_verified_at' => now(),
                ]
            );
            $users[] = $user;
        }

        // All users including admin for assignment
        $allUsers = array_merge([$admin], $users);

        // Create 8 projects with realistic data
        $projectsData = [
            [
                'title' => 'E-Commerce Website Development',
                'description' => 'Develop a modern e-commerce platform with shopping cart, payment integration, and inventory management system.',
                'deadline' => now()->addDays(60),
                'user_id' => $users[0]->id,
            ],
            [
                'title' => 'Mobile App for Task Management',
                'description' => 'Create a cross-platform mobile application for personal and team task management with real-time synchronization.',
                'deadline' => now()->addDays(45),
                'user_id' => $users[1]->id,
            ],
            [
                'title' => 'Company Website Redesign',
                'description' => 'Complete redesign of the corporate website with modern UI/UX, SEO optimization, and content management system.',
                'deadline' => now()->addDays(30),
                'user_id' => $users[2]->id,
            ],
            [
                'title' => 'Customer Relationship Management System',
                'description' => 'Build a comprehensive CRM system to manage customer interactions, sales pipeline, and support tickets.',
                'deadline' => now()->addDays(90),
                'user_id' => $users[0]->id,
            ],
            [
                'title' => 'Inventory Management Dashboard',
                'description' => 'Develop a real-time inventory tracking system with analytics, alerts, and supplier management features.',
                'deadline' => now()->addDays(75),
                'user_id' => $users[1]->id,
            ],
            [
                'title' => 'API Development for Third-party Integration',
                'description' => 'Create RESTful APIs for integrating with external services including payment gateways and shipping providers.',
                'deadline' => now()->addDays(40),
                'user_id' => $users[2]->id,
            ],
            [
                'title' => 'Data Analytics Platform',
                'description' => 'Build a business intelligence platform with data visualization, reporting, and predictive analytics capabilities.',
                'deadline' => now()->addDays(120),
                'user_id' => $users[0]->id,
            ],
            [
                'title' => 'Security Audit and Compliance',
                'description' => 'Conduct comprehensive security assessment and implement compliance measures for data protection regulations.',
                'deadline' => now()->addDays(35),
                'user_id' => $users[1]->id,
            ],
        ];

        $projects = [];
        foreach ($projectsData as $projectData) {
            $project = Project::firstOrCreate(
                ['title' => $projectData['title']],
                $projectData
            );
            $projects[] = $project;
        }

        // Create 10 tasks with realistic data
        $tasksData = [
            [
                'title' => 'Setup Development Environment',
                'status' => 'done',
                'due_date' => now()->subDays(5),
                'project_id' => $projects[0]->id,
                'assigned_to' => $allUsers[array_rand($allUsers)]->id,
            ],
            [
                'title' => 'Design Database Schema',
                'status' => 'done',
                'due_date' => now()->subDays(3),
                'project_id' => $projects[0]->id,
                'assigned_to' => $allUsers[array_rand($allUsers)]->id,
            ],
            [
                'title' => 'Implement User Authentication',
                'status' => 'in_progress',
                'due_date' => now()->addDays(7),
                'project_id' => $projects[1]->id,
                'assigned_to' => $allUsers[array_rand($allUsers)]->id,
            ],
            [
                'title' => 'Create Product Catalog Interface',
                'status' => 'in_progress',
                'due_date' => now()->addDays(10),
                'project_id' => $projects[2]->id,
                'assigned_to' => $allUsers[array_rand($allUsers)]->id,
            ],
            [
                'title' => 'Integrate Payment Gateway',
                'status' => 'todo',
                'due_date' => now()->addDays(15),
                'project_id' => $projects[3]->id,
                'assigned_to' => $allUsers[array_rand($allUsers)]->id,
            ],
            [
                'title' => 'Develop Mobile App UI Components',
                'status' => 'in_progress',
                'due_date' => now()->addDays(12),
                'project_id' => $projects[4]->id,
                'assigned_to' => $allUsers[array_rand($allUsers)]->id,
            ],
            [
                'title' => 'Implement Real-time Notifications',
                'status' => 'todo',
                'due_date' => now()->addDays(20),
                'project_id' => $projects[5]->id,
                'assigned_to' => $allUsers[array_rand($allUsers)]->id,
            ],
            [
                'title' => 'Setup API Documentation',
                'status' => 'todo',
                'due_date' => now()->addDays(8),
                'project_id' => $projects[6]->id,
                'assigned_to' => $allUsers[array_rand($allUsers)]->id,
            ],
            [
                'title' => 'Performance Optimization',
                'status' => 'todo',
                'due_date' => now()->addDays(25),
                'project_id' => $projects[7]->id,
                'assigned_to' => $allUsers[array_rand($allUsers)]->id,
            ],
            [
                'title' => 'Write Unit Tests',
                'status' => 'todo',
                'due_date' => now()->addDays(18),
                'project_id' => $projects[0]->id,
                'assigned_to' => $allUsers[array_rand($allUsers)]->id,
            ],
        ];

        foreach ($tasksData as $taskData) {
            Task::firstOrCreate(
                ['title' => $taskData['title']],
                $taskData
            );
        }
    }
}