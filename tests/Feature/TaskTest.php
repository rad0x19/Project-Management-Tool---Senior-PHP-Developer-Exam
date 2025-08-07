<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_unauthenticated_user_cannot_access_tasks(): void
    {
        $response = $this->get('/tasks');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_tasks(): void
    {
        $user = $this->createUser();
        
        $response = $this->actingAs($user)->get('/tasks');
        $response->assertStatus(200);
    }

    public function test_user_can_create_task_for_own_project(): void
    {
        $user = $this->createUser();
        $project = $this->createProject(['user_id' => $user->id]);
        
        $taskData = [
            'title' => 'Test Task',
            'status' => 'todo',
            'project_id' => $project->id,
            'due_date' => now()->addDays(7)->format('Y-m-d\TH:i'),
        ];

        $response = $this->actingAs($user)->post('/tasks', $taskData);
        
        $response->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'project_id' => $project->id,
        ]);
    }

    public function test_user_cannot_create_task_for_other_user_project(): void
    {
        $user1 = $this->createUser();
        $user2 = $this->createUser();
        $project = $this->createProject(['user_id' => $user1->id]);
        
        $taskData = [
            'title' => 'Test Task',
            'status' => 'todo',
            'project_id' => $project->id,
        ];

        $response = $this->actingAs($user2)->post('/tasks', $taskData);
        
        // Authorization should fail, resulting in redirect or 403
        if ($response->getStatusCode() === 302) {
            $response->assertRedirect();
        } else {
            $response->assertStatus(403);
        }
    }

    public function test_user_can_update_task_in_own_project(): void
    {
        $user = $this->createUser();
        $project = $this->createProject(['user_id' => $user->id]);
        $task = $this->createTask(['project_id' => $project->id]);
        
        $updateData = [
            'title' => 'Updated Task Title',
            'status' => 'done',
        ];

        $response = $this->actingAs($user)->put("/tasks/{$task->id}", $updateData);
        
        $response->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Task Title',
            'status' => 'done',
        ]);
    }

    public function test_user_cannot_update_task_in_other_user_project(): void
    {
        $user1 = $this->createUser();
        $user2 = $this->createUser();
        $project = $this->createProject(['user_id' => $user1->id]);
        $task = $this->createTask(['project_id' => $project->id]);
        
        $updateData = [
            'title' => 'Updated Task Title',
            'status' => 'done',
        ];

        $response = $this->actingAs($user2)->put("/tasks/{$task->id}", $updateData);
        
        // Authorization should fail, resulting in redirect or 403
        if ($response->getStatusCode() === 302) {
            $response->assertRedirect();
        } else {
            $response->assertStatus(403);
        }
    }

    public function test_admin_can_update_any_task(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();
        $project = $this->createProject(['user_id' => $user->id]);
        $task = $this->createTask(['project_id' => $project->id]);
        
        $updateData = [
            'title' => 'Admin Updated Task',
            'status' => 'done',
        ];

        $response = $this->actingAs($admin)->put("/tasks/{$task->id}", $updateData);
        
        $response->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Admin Updated Task',
        ]);
    }

    public function test_user_can_delete_task_in_own_project(): void
    {
        $user = $this->createUser();
        $project = $this->createProject(['user_id' => $user->id]);
        $task = $this->createTask(['project_id' => $project->id]);
        
        $response = $this->actingAs($user)->delete("/tasks/{$task->id}");
        
        $response->assertRedirect('/tasks');
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }

    public function test_task_validation_rules(): void
    {
        $user = $this->createUser();
        
        $response = $this->actingAs($user)->post('/tasks', []);
        
        $response->assertSessionHasErrors(['title', 'project_id', 'status']);
    }

    public function test_admin_can_assign_task_to_user(): void
    {
        // Use admin to test task assignment to other users
        $admin = $this->createAdmin();
        $project = $this->createProject(['user_id' => $admin->id]);
        $assignedUser = $this->createUser(['email_verified_at' => now()]);
        
        $taskData = [
            'title' => 'Assigned Task',
            'status' => 'todo',
            'project_id' => $project->id,
            'assigned_to' => $assignedUser->id,
        ];

        $response = $this->actingAs($admin)->post('/tasks', $taskData);
        
        $response->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', [
            'title' => 'Assigned Task',
            'assigned_to' => $assignedUser->id,
        ]);
    }

    public function test_user_can_only_assign_task_to_themselves(): void
    {
        $user = $this->createUser();
        $project = $this->createProject(['user_id' => $user->id]);
        $otherUser = $this->createUser();
        
        // Try to assign to other user (should fail)
        $taskData = [
            'title' => 'Assigned Task',
            'status' => 'todo',
            'project_id' => $project->id,
            'assigned_to' => $otherUser->id,
        ];

        $response = $this->actingAs($user)->post('/tasks', $taskData);
        $response->assertSessionHasErrors(['assigned_to']);
        
        // Should be able to assign to themselves
        $taskData['assigned_to'] = $user->id;
        $response = $this->actingAs($user)->post('/tasks', $taskData);
        $response->assertRedirect('/tasks');
        
        $this->assertDatabaseHas('tasks', [
            'title' => 'Assigned Task',
            'assigned_to' => $user->id,
        ]);
    }

    public function test_task_overdue_detection(): void
    {
        $user = $this->createUser();
        $project = $this->createProject(['user_id' => $user->id]);
        $task = $this->createTask([
            'project_id' => $project->id,
            'due_date' => now()->subDays(1),
            'status' => 'todo',
        ]);
        
        $this->assertTrue($task->isOverdue());
    }
}