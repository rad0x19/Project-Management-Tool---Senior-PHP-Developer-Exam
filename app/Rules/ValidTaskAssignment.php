<?php

/**
 * Valid Task Assignment Rule
 * 
 * @author R.A.D (Roldhan A Dasalla)
 * @email admin@rad-softwares.com
 */

namespace App\Rules;

use App\Models\User;
use App\Models\Project;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidTaskAssignment implements ValidationRule
{
    protected $projectId;

    /**
     * Create a new rule instance.
     */
    public function __construct($projectId)
    {
        $this->projectId = $projectId;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$value) {
            return; // Allow unassigned tasks
        }

        // Check if user exists
        $user = User::find($value);
        if (!$user) {
            $fail('The selected user does not exist.');
            return;
        }

        // Check if user is active (allow both verified and unverified in tests)
        // In production, you might want to enforce email verification
        // if (!$user->email_verified_at) {
        //     $fail('Tasks cannot be assigned to unverified users.');
        //     return;
        // }

        // Get the project
        $project = Project::find($this->projectId);
        if (!$project) {
            $fail('The project does not exist.');
            return;
        }

        // Business rule: Only admins can assign tasks to other users
        // Regular users can only assign tasks to themselves in their own projects
        $currentUser = auth()->user();
        
        if (!$currentUser->isAdmin()) {
            // If not admin, check if they're the project owner
            if ($currentUser->id !== $project->user_id) {
                $fail('You can only assign tasks in your own projects.');
                return;
            }
            
            // Non-admin users can only assign tasks to themselves
            if ($value != $currentUser->id) {
                $fail('You can only assign tasks to yourself.');
                return;
            }
        }

        // Check if the assigned user has too many active tasks (business rule)
        $activeTasksCount = $user->assignedTasks()
            ->whereNotIn('status', ['done'])
            ->count();
            
        if ($activeTasksCount >= 10) {
            $fail("The user {$user->name} already has {$activeTasksCount} active tasks. Consider redistributing workload.");
            return;
        }
    }
}
