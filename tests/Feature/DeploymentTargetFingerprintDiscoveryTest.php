<?php

namespace Tests\Feature;

use App\Models\DeploymentTarget;
use App\Models\User;
use App\Services\Deployment\Ssh\SshHostKeyDiscoverer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class DeploymentTargetFingerprintDiscoveryTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        $user = User::factory()->create();

        $user->forceFill([
            'is_admin' => true,
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->actingAs($user);

        return $user;
    }

    private function makeTarget(User $user, array $attributes = []): DeploymentTarget
    {
        $target = DeploymentTarget::create([
            'name' => 'Test target',
            'host' => '192.0.2.10',
            'port' => 22,
            'username' => 'deploy',
            'private_key' => 'test-private-key',
            'created_by' => $user->id,
        ]);

        if ($attributes !== []) {
            $target->forceFill($attributes)->save();
        }

        return $target->refresh();
    }

    public function test_successful_discovery_saves_new_fingerprint_and_clears_old_approval(): void
    {
        $user = $this->makeAdmin();

        $target = $this->makeTarget($user, [
            'discovered_host_fingerprint' => 'SHA256:OldFingerprintValue12345678901234567890123',
            'host_fingerprint' => 'SHA256:OldFingerprintValue12345678901234567890123',
            'host_fingerprint_confirmed_at' => now(),
            'status' => DeploymentTarget::STATUS_VERIFIED,
        ]);

        $discovery = Mockery::mock(SshHostKeyDiscoverer::class);
        $discovery->shouldReceive('discover')
            ->once()
            ->with('192.0.2.10', 22, Mockery::type('int'))
            ->andReturn('SHA256:NewFingerprintValue12345678901234567890123');

        $this->app->instance(SshHostKeyDiscoverer::class, $discovery);

        $response = $this->post(route(
            'admin.deployment-targets.discover-fingerprint',
            $target
        ));

        $response->assertRedirect(route('admin.deployment-targets.index'));

        $target->refresh();

        $this->assertSame(
            'SHA256:NewFingerprintValue12345678901234567890123',
            $target->discovered_host_fingerprint
        );
        $this->assertNull($target->host_fingerprint);
        $this->assertNull($target->host_fingerprint_confirmed_at);
        $this->assertSame(DeploymentTarget::STATUS_PENDING, $target->status);
        $this->assertNull($target->last_check_error);
        $this->assertNotNull($target->last_checked_at);
    }

    public function test_failed_discovery_records_generic_error_without_exposing_exception(): void
    {
        $user = $this->makeAdmin();
        $target = $this->makeTarget($user);

        $discovery = Mockery::mock(SshHostKeyDiscoverer::class);
        $discovery->shouldReceive('discover')
            ->once()
            ->andThrow(new \RuntimeException('Sensitive connection detail'));

        $this->app->instance(SshHostKeyDiscoverer::class, $discovery);

        $response = $this->post(route(
            'admin.deployment-targets.discover-fingerprint',
            $target
        ));

        $response->assertRedirect(route('admin.deployment-targets.index'));
        $response->assertSessionHas('error');

        $target->refresh();

        $this->assertStringContainsString(
            'SSH fingerprint discovery failed',
            $target->last_check_error
        );
        $this->assertStringNotContainsString(
            'Sensitive connection detail',
            $target->last_check_error
        );
        $this->assertNotNull($target->last_checked_at);
        $this->assertNull($target->discovered_host_fingerprint);
    }

    public function test_disabled_target_is_not_discovered(): void
    {
        $user = $this->makeAdmin();

        $target = $this->makeTarget($user, [
            'status' => DeploymentTarget::STATUS_DISABLED,
        ]);

        $discovery = Mockery::mock(SshHostKeyDiscoverer::class);
        $discovery->shouldNotReceive('discover');

        $this->app->instance(SshHostKeyDiscoverer::class, $discovery);

        $response = $this->post(route(
            'admin.deployment-targets.discover-fingerprint',
            $target
        ));

        $response->assertRedirect(route('admin.deployment-targets.index'));
        $response->assertSessionHas('error');

        $this->assertSame(
            DeploymentTarget::STATUS_DISABLED,
            $target->fresh()->status
        );
    }
}
