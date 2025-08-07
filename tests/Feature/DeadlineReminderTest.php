<?php

/**
 * Deadline Reminder Test
 * 
 * @author R.A.D (Roldhan A Dasalla)
 * @email admin@rad-softwares.com
 */

namespace Tests\Feature;

use App\Models\User;
use App\Models\Project;
use App\Notifications\ProjectDeadlineReminder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class DeadlineReminderTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_deadline_reminder_sent_for_upcoming_deadline(): void
    {
        Notification::fake();

        $user = $this->createUser();
        $project = $this->createProject([
            'user_id' => $user->id,
            'deadline' => now()->addDays(3),
        ]);

        $this->artisan('reminders:send-deadline --days=3')
            ->assertExitCode(0);

        Notification::assertSentTo(
            $user,
            ProjectDeadlineReminder::class,
            function ($notification) use ($project) {
                return $notification->project->id === $project->id 
                    && $notification->daysUntilDeadline === 3;
            }
        );
    }

    public function test_deadline_reminder_sent_for_overdue_project(): void
    {
        Notification::fake();

        $user = $this->createUser();
        $project = $this->createProject([
            'user_id' => $user->id,
            'deadline' => now()->subDays(2),
        ]);

        $this->artisan('reminders:send-deadline')
            ->assertExitCode(0);

        Notification::assertSentTo(
            $user,
            ProjectDeadlineReminder::class,
            function ($notification) use ($project) {
                return $notification->project->id === $project->id 
                    && $notification->daysUntilDeadline < 0;
            }
        );
    }

    public function test_deadline_reminder_not_sent_for_completed_project(): void
    {
        Notification::fake();

        $user = $this->createUser();
        $project = $this->createProject([
            'user_id' => $user->id,
            'deadline' => now()->subDays(1),
        ]);

        // Create completed task to make project 100% complete
        $this->createTask([
            'project_id' => $project->id,
            'status' => 'done',
        ]);

        $this->artisan('reminders:send-deadline')
            ->assertExitCode(0);

        Notification::assertNotSentTo($user, ProjectDeadlineReminder::class);
    }

    public function test_deadline_reminder_email_content(): void
    {
        $user = $this->createUser(['name' => 'John Doe']);
        $project = $this->createProject([
            'title' => 'Test Project',
            'description' => 'Test Description',
            'deadline' => now()->addDays(3),
        ]);

        $notification = new ProjectDeadlineReminder($project, 3);
        $mail = $notification->toMail($user);

        $this->assertEquals("Project Deadline Reminder: Test Project", $mail->subject);
        $this->assertStringContainsString('Hello John Doe!', $mail->greeting);
        $this->assertStringContainsString('Test Project', $mail->introLines[1]);
        $this->assertStringContainsString('3 day(s)', $mail->introLines[1]);
    }

    public function test_custom_validation_rules_work(): void
    {
        $user = $this->createUser();

        // Test ValidProjectDeadline rule
        $response = $this->actingAs($user)->post('/projects', [
            'title' => 'Test Project',
            'deadline' => now()->subDay()->toISOString(), // Past date
        ]);

        $response->assertSessionHasErrors('deadline');

        // Test ValidTaskAssignment rule
        $project = $this->createProject(['user_id' => $user->id]);
        $otherUser = $this->createUser();

        $response = $this->actingAs($user)->post('/tasks', [
            'title' => 'Test Task',
            'status' => 'todo',
            'project_id' => $project->id,
            'assigned_to' => $otherUser->id, // Non-admin assigning to other user
        ]);

        $response->assertSessionHasErrors('assigned_to');
    }
}
