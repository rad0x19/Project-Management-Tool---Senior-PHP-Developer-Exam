<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Set up the test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();
    }

    /**
     * Create a test user
     */
    protected function createUser($attributes = []): \App\Models\User
    {
        return \App\Models\User::create(array_merge([
            'name' => 'Test User',
            'email' => 'test' . rand(1000, 9999) . '@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ], $attributes));
    }

    /**
     * Create an admin user
     */
    protected function createAdmin($attributes = []): \App\Models\User
    {
        return $this->createUser(array_merge([
            'name' => 'Admin User',
            'email' => 'admin' . rand(1000, 9999) . '@example.com',
            'role' => 'admin',
        ], $attributes));
    }

    /**
     * Create a test project
     */
    protected function createProject($attributes = []): \App\Models\Project
    {
        $user = $attributes['user_id'] ?? $this->createUser()->id;
        
        // Create a default deadline on next weekday at 10 AM if not provided
        $defaultDeadline = now()->addDays(30);
        while ($defaultDeadline->isWeekend()) {
            $defaultDeadline->addDay();
        }
        $defaultDeadline->setTime(10, 0);
        
        return \App\Models\Project::create(array_merge([
            'title' => 'Test Project',
            'description' => 'This is a test project',
            'deadline' => $defaultDeadline,
            'user_id' => $user,
        ], $attributes));
    }

    /**
     * Create a test task
     */
    protected function createTask($attributes = []): \App\Models\Task
    {
        $project = $attributes['project_id'] ?? $this->createProject()->id;
        
        return \App\Models\Task::create(array_merge([
            'title' => 'Test Task',
            'description' => 'This is a test task',
            'status' => 'todo',
            'project_id' => $project,
            'due_date' => now()->addDays(7),
        ], $attributes));
    }
}