<?php

/**
 * Send Deadline Reminders Command
 * 
 * @author R.A.D (Roldhan A Dasalla)
 * @email admin@rad-softwares.com
 */

namespace App\Console\Commands;

use App\Models\Project;
use App\Notifications\ProjectDeadlineReminder;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendDeadlineReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:send-deadline {--days=* : Days before deadline to send reminders (default: 7,3,1)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email reminders for upcoming project deadlines and overdue projects';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting deadline reminder process...');

        // Get reminder days from option or use defaults
        $reminderDays = $this->option('days') ?: [7, 3, 1];
        
        // Convert to integers
        $reminderDays = array_map('intval', $reminderDays);
        
        $totalReminders = 0;

        // Send reminders for upcoming deadlines
        foreach ($reminderDays as $days) {
            $targetDate = Carbon::now()->addDays($days)->startOfDay();
            
            $projects = Project::with('user')
                ->whereDate('deadline', $targetDate)
                ->whereNotNull('deadline')
                ->get();

            foreach ($projects as $project) {
                if ($project->user) {
                    $project->user->notify(new ProjectDeadlineReminder($project, $days));
                    $totalReminders++;
                    
                    $this->line("Sent reminder for '{$project->title}' to {$project->user->email} ({$days} days)");
                }
            }
        }

        // Send reminders for overdue projects
        $overdueProjects = Project::with('user')
            ->where('deadline', '<', Carbon::now()->startOfDay())
            ->whereNotNull('deadline')
            ->get();

        foreach ($overdueProjects as $project) {
            if ($project->user && $project->completion_percentage < 100) {
                $daysOverdue = Carbon::now()->startOfDay()->diffInDays($project->deadline, false);
                $project->user->notify(new ProjectDeadlineReminder($project, $daysOverdue));
                $totalReminders++;
                
                $this->line("Sent overdue reminder for '{$project->title}' to {$project->user->email} ({$daysOverdue} days overdue)");
            }
        }

        $this->info("Completed! Sent {$totalReminders} deadline reminders.");
        
        return Command::SUCCESS;
    }
}
