<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditLog>
 */
class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    public function definition(): array
    {
        $actions = [
            'login' => 'User logged into AgriMill system.',
            'logout' => 'User logged out of AgriMill system.',
            'login_failed' => 'Failed login attempt detected.',
            'procurement_recorded' => 'Recorded new palay procurement transaction.',
            'batch_stage_advanced' => 'Advanced milling batch to next processing stage.',
            'grain_assessment_completed' => 'Completed AI grain quality assessment scan.',
            'inventory_movement_recorded' => 'Recorded warehouse stock movement.',
            'report_generated' => 'Exported operational report.',
        ];

        $action = fake()->randomElement(array_keys($actions));

        return [
            'user_id' => User::factory(),
            'action' => $action,
            'description' => $actions[$action],
            'subject_type' => str_starts_with($action, 'grain') ? 'App\\Models\\GrainAssessment' : null,
            'subject_id' => str_starts_with($action, 'grain') ? fake()->numberBetween(1, 30) : null,
            'metadata' => ['source' => 'agrimill_web', 'module' => 'audit'],
            'ip_address' => fake()->ipv4(),
            'logged_at' => fake()->dateTimeBetween('-14 days', 'now'),
        ];
    }
}
