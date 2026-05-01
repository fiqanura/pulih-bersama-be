<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

final class DeleteUserTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        if (!extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('pdo_sqlite extension is not available for sqlite :memory: tests.');
        }

        parent::setUp();
    }

    public function test_requires_authentication(): void
    {
        $target = User::factory()->create();

        $this->deleteJson("/api/users/{$target->id}")
            ->assertStatus(401);
    }

    public function test_forbids_non_admin(): void
    {
        $actor = User::factory()->create(['role' => 'user']);
        $target = User::factory()->create();

        Sanctum::actingAs($actor);

        $this->deleteJson("/api/users/{$target->id}")
            ->assertStatus(403)
            ->assertJson([
                'message' => 'Akses ditolak',
            ]);
    }

    public function test_deletes_user_for_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $target = User::factory()->create();

        Sanctum::actingAs($admin);

        $this->deleteJson("/api/users/{$target->id}")
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'message' => 'User berhasil dihapus',
            ]);

        $this->assertDatabaseMissing('users', [
            'id' => $target->id,
        ]);
    }

    public function test_returns_404_when_user_missing(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Sanctum::actingAs($admin);

        $this->deleteJson('/api/users/999999')
            ->assertStatus(404)
            ->assertJson([
                'message' => 'User tidak ditemukan',
            ]);
    }
}
