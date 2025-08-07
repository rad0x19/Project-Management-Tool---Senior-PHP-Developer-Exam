<?php

/**
 * Add Database Indexes for Performance
 * 
 * @author R.A.D (Roldhan A Dasalla)
 * @email admin@rad-softwares.com
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Index for user projects queries
            $table->index('user_id', 'projects_user_id_index');
            
            // Index for deadline queries (reminders, overdue)
            $table->index('deadline', 'projects_deadline_index');
            
            // Composite index for user + deadline queries
            $table->index(['user_id', 'deadline'], 'projects_user_deadline_index');
            
            // Index for deleted_at (soft deletes)
            $table->index('deleted_at', 'projects_deleted_at_index');
            
            // Composite index for active projects by user
            $table->index(['user_id', 'deleted_at'], 'projects_user_active_index');
        });

        Schema::table('tasks', function (Blueprint $table) {
            // Index for project tasks queries
            $table->index('project_id', 'tasks_project_id_index');
            
            // Index for status filtering
            $table->index('status', 'tasks_status_index');
            
            // Index for assigned tasks
            $table->index('assigned_to', 'tasks_assigned_to_index');
            
            // Index for due date queries
            $table->index('due_date', 'tasks_due_date_index');
            
            // Composite index for project + status (progress calculation)
            $table->index(['project_id', 'status'], 'tasks_project_status_index');
            
            // Composite index for overdue tasks
            $table->index(['due_date', 'status'], 'tasks_due_status_index');
            
            // Index for deleted_at (soft deletes)
            $table->index('deleted_at', 'tasks_deleted_at_index');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            // Index for user activity queries
            $table->index('user_id', 'activity_logs_user_id_index');
            
            // Index for project activity queries
            $table->index('project_id', 'activity_logs_project_id_index');
            
            // Index for task activity queries  
            $table->index('task_id', 'activity_logs_task_id_index');
            
            // Index for action type filtering
            $table->index('action', 'activity_logs_action_index');
            
            // Composite index for project activity timeline
            $table->index(['project_id', 'created_at'], 'activity_logs_project_timeline_index');
            
            // Composite index for user activity timeline
            $table->index(['user_id', 'created_at'], 'activity_logs_user_timeline_index');
        });

        Schema::table('users', function (Blueprint $table) {
            // Index for role-based queries
            $table->index('role', 'users_role_index');
            
            // Index for email verification queries
            $table->index('email_verified_at', 'users_email_verified_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex('projects_user_id_index');
            $table->dropIndex('projects_deadline_index');
            $table->dropIndex('projects_user_deadline_index');
            $table->dropIndex('projects_deleted_at_index');
            $table->dropIndex('projects_user_active_index');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex('tasks_project_id_index');
            $table->dropIndex('tasks_status_index');
            $table->dropIndex('tasks_assigned_to_index');
            $table->dropIndex('tasks_due_date_index');
            $table->dropIndex('tasks_project_status_index');
            $table->dropIndex('tasks_due_status_index');
            $table->dropIndex('tasks_deleted_at_index');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex('activity_logs_user_id_index');
            $table->dropIndex('activity_logs_project_id_index');
            $table->dropIndex('activity_logs_task_id_index');
            $table->dropIndex('activity_logs_action_index');
            $table->dropIndex('activity_logs_project_timeline_index');
            $table->dropIndex('activity_logs_user_timeline_index');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_role_index');
            $table->dropIndex('users_email_verified_index');
        });
    }
};
