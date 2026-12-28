<?php

namespace Tests\Feature;

use App\Models\DeploymentTarget;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeploymentTargetFingerprintApprovalTest extends TestCase
{
    use RefreshDatabase;

    private const FINGERPRINT =
        'SHA256:ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopq';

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

    private function makeTarget(
        User $user,
        array $attributes = []
    ): DeploymentTarget {
        $target = DeploymentTarget::create([
            'name' => 'Test target',
            'host' => '192.0.2.10',
            'port' => 22,
            'username' => 'deploy',
            'private_key' => 'test-private-key',
            'created_by' => $user->id,
        ]);

        $target->forceFill(array_merge([
            'discovered_host_fingerprint' => self::FINGERPRINT,
            'status' => DeploymentTarget::STATUS_PENDING,
        ], $attributes))->save();

        return $target->refresh();
    }

    public function test_admin_can_approve_discovered_fingerprint(): void
    {
        $user = $this->makeAdmin();
        $target = $this->makeTarget($user);

        $response = $this->post(
            route('admin.deployment-targets.approve-fingerprint', $target),
            ['confirm_fingerprint' => '1']
        );

        $response->assertRedirect(
            route('admin.deployment-targets.index')
        );
        $response->assertSessionHas('success');

        $target->refresh();

        $this->assertSame(
            self::FINGERPRINT,
            $target->host_fingerprint
        );

        $this->assertNotNull(
            $target->host_fingerprint_confirmed_at
        );

        $this->assertSame(
            DeploymentTarget::STATUS_VERIFIED,
            $target->status
        );
    }

    public function test_approval_requires_explicit_confirmation(): void
    {
        $user = $this->makeAdmin();
        $target = $this->makeTarget($user);

        $response = $this->post(
            route('admin.deployment-targets.approve-fingerprint', $target),
            []
        );

        $response->assertSessionHasErrors('confirm_fingerprint');

        $target->refresh();

        $this->assertNull($target->host_fingerprint);
        $this->assertNull($target->host_fingerprint_confirmed_at);
        $this->assertSame(
            DeploymentTarget::STATUS_PENDING,
            $target->status
        );
    }

    public function test_approval_is_rejected_without_discovered_fingerprint(): void
    {
        $user = $this->makeAdmin();

        $target = $this->makeTarget($user, [
            'discovered_host_fingerprint' => null,
        ]);

        $response = $this->post(
            route('admin.deployment-targets.approve-fingerprint', $target),
            ['confirm_fingerprint' => '1']
        );

        $response->assertRedirect(
            route('admin.deployment-targets.index')
        );
        $response->assertSessionHas('error');

        $target->refresh();

        $this->assertNull($target->host_fingerprint);
        $this->assertNull($target->host_fingerprint_confirmed_at);
    }

    public function test_disabled_target_cannot_be_approved(): void
    {
        $user = $this->makeAdmin();

        $target = $this->makeTarget($user, [
            'status' => DeploymentTarget::STATUS_DISABLED,
        ]);

        $response = $this->post(
            route('admin.deployment-targets.approve-fingerprint', $target),
            ['confirm_fingerprint' => '1']
        );

        $response->assertRedirect(
            route('admin.deployment-targets.index')
        );
        $response->assertSessionHas('error');

        $target->refresh();

        $this->assertNull($target->host_fingerprint);
        $this->assertNull($target->host_fingerprint_confirmed_at);
        $this->assertSame(
            DeploymentTarget::STATUS_DISABLED,
            $target->status
        );
    }
}
