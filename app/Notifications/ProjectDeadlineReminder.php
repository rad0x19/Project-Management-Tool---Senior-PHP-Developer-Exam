<?php

/**
 * Project Deadline Reminder Notification
 * 
 * @author R.A.D (Roldhan A Dasalla)
 * @email admin@rad-softwares.com
 */

namespace App\Notifications;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectDeadlineReminder extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * The project instance.
     */
    public Project $project;

    /**
     * The number of days until deadline.
     */
    public int $daysUntilDeadline;

    /**
     * Create a new notification instance.
     */
    public function __construct(Project $project, int $daysUntilDeadline)
    {
        $this->project = $project;
        $this->daysUntilDeadline = $daysUntilDeadline;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->daysUntilDeadline > 0 
            ? "Project Deadline Reminder: {$this->project->title}"
            : "Project Overdue: {$this->project->title}";

        $greeting = $this->daysUntilDeadline > 0
            ? "Your project deadline is approaching!"
            : "Your project is overdue!";

        $message = $this->daysUntilDeadline > 0
            ? "Your project '{$this->project->title}' is due in {$this->daysUntilDeadline} day(s)."
            : "Your project '{$this->project->title}' was due on {$this->project->deadline->format('M j, Y')}.";

        return (new MailMessage)
            ->subject($subject)
            ->greeting("Hello {$notifiable->name}!")
            ->line($greeting)
            ->line($message)
            ->when($this->project->description, function ($mail) {
                return $mail->line("Description: {$this->project->description}");
            })
            ->line("Deadline: {$this->project->deadline->format('M j, Y \a\t g:i A')}")
            ->line("Completion: {$this->project->completion_percentage}%")
            ->action('View Project', url("/projects/{$this->project->id}"))
            ->line('Please take action to ensure timely completion.')
            ->salutation('Best regards, Project Management Team');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'project_id' => $this->project->id,
            'project_title' => $this->project->title,
            'deadline' => $this->project->deadline,
            'days_until_deadline' => $this->daysUntilDeadline,
            'completion_percentage' => $this->project->completion_percentage,
            'message' => $this->daysUntilDeadline > 0
                ? "Project '{$this->project->title}' is due in {$this->daysUntilDeadline} day(s)."
                : "Project '{$this->project->title}' is overdue.",
        ];
    }
}
