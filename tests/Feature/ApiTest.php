<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class ApiTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_unauthenticated_user_cannot_access_api_endpoints(): void
    {
        $response = $this->getJson('/api/projects');
        $response->assertStatus(401);
        
        $response = $this->getJson('/api/tasks');
        $response->assertStatus(401);
    }

    public function test_user_can_register_via_api(): void
    {
        $userData = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->postJson('/api/register', $userData);
        
        $response->assertStatus(201);
        
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
        ]);
    }

    public function test_user_can_login_via_api(): void
    {
        $user = $this->createUser([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);
        
        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_get_projects_via_api(): void
    {
        $user = $this->createUser();
        $project = $this->createProject(['user_id' => $user->id]);
        
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/projects');
        
        $response->assertStatus(200);
    }

    public function test_user_can_create_project_via_api(): void
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);
        
        // Find next weekday at 10 AM for the deadline
        $deadline = now()->addDays(30);
        while ($deadline->isWeekend()) {
            $deadline->addDay();
        }
        $deadline->setTime(10, 0); // Set to 10 AM (business hours)
        
        $projectData = [
            'title' => 'API Test Project',
            'description' => 'Created via API',
            'deadline' => $deadline->toISOString(),
        ];

        $response = $this->postJson('/api/projects', $projectData);
        
        $response->assertStatus(201);
        
        $this->assertDatabaseHas('projects', [
            'title' => 'API Test Project',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_can_update_own_project_via_api(): void
    {
        $user = $this->createUser();
        $project = $this->createProject(['user_id' => $user->id]);
        
        Sanctum::actingAs($user);
        
        $updateData = [
            'title' => 'Updated API Project',
            'description' => 'Updated via API',
        ];

        $response = $this->putJson("/api/projects/{$project->id}", $updateData);
        
        $response->assertStatus(200);
        
        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => 'Updated API Project',
        ]);
    }

    public function test_user_cannot_update_other_user_project_via_api(): void
    {
        $user1 = $this->createUser();
        $user2 = $this->createUser();
        $project = $this->createProject(['user_id' => $user1->id]);
        
        Sanctum::actingAs($user2);
        
        $updateData = [
            'title' => 'Unauthorized Update',
        ];

        $response = $this->putJson("/api/projects/{$project->id}", $updateData);
        
        $response->assertStatus(403);
    }

    public function test_user_can_delete_own_project_via_api(): void
    {
        $user = $this->createUser();
        $project = $this->createProject(['user_id' => $user->id]);
        
        Sanctum::actingAs($user);

        $response = $this->deleteJson("/api/projects/{$project->id}");
        
        $response->assertStatus(200);
        
        $this->assertSoftDeleted('projects', ['id' => $project->id]);
    }

    public function test_authenticated_user_can_get_tasks_via_api(): void
    {
        $user = $this->createUser();
        $project = $this->createProject(['user_id' => $user->id]);
        $task = $this->createTask(['project_id' => $project->id]);
        
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/tasks');
        
        $response->assertStatus(200);
    }

    public function test_user_can_create_task_via_api(): void
    {
        $user = $this->createUser();
        $project = $this->createProject(['user_id' => $user->id]);
        
        Sanctum::actingAs($user);
        
        $taskData = [
            'title' => 'API Test Task',
            'status' => 'todo',
            'project_id' => $project->id,
            'due_date' => now()->addDays(7)->toISOString(),
        ];

        $response = $this->postJson('/api/tasks', $taskData);
        
        $response->assertStatus(201);
        
        $this->assertDatabaseHas('tasks', [
            'title' => 'API Test Task',
            'project_id' => $project->id,
        ]);
    }

    public function test_user_can_update_task_via_api(): void
    {
        $user = $this->createUser();
        $project = $this->createProject(['user_id' => $user->id]);
        $task = $this->createTask(['project_id' => $project->id]);
        
        Sanctum::actingAs($user);
        
        $updateData = [
            'title' => 'Updated API Task',
            'status' => 'done',
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);
        
        $response->assertStatus(200);
        
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated API Task',
            'status' => 'done',
        ]);
    }

    public function test_user_can_delete_task_via_api(): void
    {
        $user = $this->createUser();
        $project = $this->createProject(['user_id' => $user->id]);
        $task = $this->createTask(['project_id' => $project->id]);
        
        Sanctum::actingAs($user);

        $response = $this->deleteJson("/api/tasks/{$task->id}");
        
        $response->assertStatus(200);
        
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }

    public function test_api_validation_errors_are_properly_formatted(): void
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);
        
        $response = $this->postJson('/api/projects', []);
        
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['title']);
    }

    public function test_user_can_logout_via_api(): void
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/logout');
        
        $response->assertStatus(200);
    }

    public function test_api_returns_current_user_info(): void
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/user');
        
        $response->assertStatus(200)
                 ->assertJson([
                     'data' => [
                         'id' => $user->id,
                         'name' => $user->name,
                         'email' => $user->email,
                     ]
                 ]);
    }
}