<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuditLogApiTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role): User
    {
        return User::factory()->create([
            'password' => Hash::make('AgriM!ll#2026'),
            'role' => $role,
            'is_active' => true,
        ]);
    }

    public function test_user_can_login_with_jwt_and_record_audit_log(): void
    {
        $owner = $this->createUser('mill_owner');

        $response = $this->postJson('/api/v1/login', [
            'email' => $owner->email,
            'password' => 'AgriM!ll#2026',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.token_type', 'bearer')
            ->assertJsonStructure(['data' => ['access_token', 'token_type', 'expires_in', 'user']]);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $owner->id,
            'action' => 'login',
        ]);
    }

    public function test_mill_owner_can_crud_filter_sort_and_include_audit_logs(): void
    {
        $owner = $this->createUser('mill_owner');
        $token = auth('api')->login($owner);

        $create = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/audit-logs', [
                'data' => [
                    'attributes' => [
                        'action' => 'procurement_recorded',
                        'description' => 'Recorded PAL-1124-001 procurement.',
                        'ipAddress' => '127.0.0.1',
                    ],
                ],
            ]);

        $create->assertCreated()
            ->assertJsonPath('data.type', 'audit_log')
            ->assertJsonPath('data.attributes.action', 'procurement_recorded');

        $id = $create->json('data.id');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/audit-logs?action=procurement_recorded&include=user&sort=-loggedAt')
            ->assertOk()
            ->assertJsonPath('data.0.attributes.action', 'procurement_recorded');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->patchJson("/api/v1/audit-logs/{$id}", [
                'data' => [
                    'attributes' => [
                        'description' => 'Updated procurement audit note.',
                    ],
                ],
            ])
            ->assertOk()
            ->assertJsonPath('data.attributes.description', 'Updated procurement audit note.');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/v1/audit-logs/{$id}")
            ->assertOk();
    }

    public function test_scale_clerk_follows_principle_of_least_privilege(): void
    {
        $owner = $this->createUser('mill_owner');
        $clerk = $this->createUser('scale_clerk');

        $ownerLog = AuditLog::factory()->create(['user_id' => $owner->id, 'action' => 'user_created']);
        $clerkLog = AuditLog::factory()->create(['user_id' => $clerk->id, 'action' => 'login']);

        $token = auth('api')->login($clerk);

        // Clerk can only see own logs in index
        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/audit-logs')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $clerkLog->id);

        // Clerk cannot view or delete owner's log
        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson("/api/v1/audit-logs/{$ownerLog->id}")
            ->assertForbidden();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson("/api/v1/audit-logs/{$clerkLog->id}")
            ->assertForbidden();
    }
}
