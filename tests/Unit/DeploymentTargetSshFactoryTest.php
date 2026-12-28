<?php

namespace Tests\Unit;

use App\Models\DeploymentTarget;
use App\Services\Deployment\Ssh\DeploymentTargetSshFactory;
use App\Services\Deployment\Ssh\SshConnection;
use InvalidArgumentException;
use RuntimeException;
use Tests\TestCase;

class DeploymentTargetSshFactoryTest extends TestCase
{
    private function makeTarget(array $attributes = []): DeploymentTarget
    {
        $fingerprint = 'SHA256:' . str_repeat('A', 43);

        $target = new DeploymentTarget();

        $target->forceFill(array_merge([
            'name' => 'Test target',
            'host' => '192.0.2.10',
            'port' => 22,
            'username' => 'inventory-reader',
            'private_key' => 'placeholder-private-key',
            'passphrase' => null,
            'discovered_host_fingerprint' => $fingerprint,
            'host_fingerprint' => $fingerprint,
            'host_fingerprint_confirmed_at' => now(),
            'status' => DeploymentTarget::STATUS_PENDING,
        ], $attributes));

        return $target;
    }

    public function test_pending_target_with_approved_fingerprint_constructs_without_connecting(): void
    {
        $connection = app(DeploymentTargetSshFactory::class)
            ->make($this->makeTarget());

        $this->assertInstanceOf(SshConnection::class, $connection);
    }

    public function test_verified_target_with_approved_fingerprint_constructs_connection(): void
    {
        $connection = app(DeploymentTargetSshFactory::class)
            ->make($this->makeTarget([
                'status' => DeploymentTarget::STATUS_VERIFIED,
            ]));

        $this->assertInstanceOf(SshConnection::class, $connection);
    }

    public function test_pending_target_without_approval_is_rejected(): void
    {
        $this->expectException(RuntimeException::class);

        app(DeploymentTargetSshFactory::class)->make(
            $this->makeTarget([
                'host_fingerprint_confirmed_at' => null,
            ])
        );
    }

    public function test_discovered_fingerprint_without_approval_is_rejected(): void
    {
        $this->expectException(RuntimeException::class);

        app(DeploymentTargetSshFactory::class)->make(
            $this->makeTarget([
                'host_fingerprint' => null,
                'host_fingerprint_confirmed_at' => null,
            ])
        );
    }

    public function test_mismatched_approved_fingerprint_is_rejected(): void
    {
        $this->expectException(RuntimeException::class);

        app(DeploymentTargetSshFactory::class)->make(
            $this->makeTarget([
                'host_fingerprint' => 'SHA256:' . str_repeat('B', 43),
            ])
        );
    }

    public function test_disabled_target_is_rejected(): void
    {
        $this->expectException(RuntimeException::class);

        app(DeploymentTargetSshFactory::class)->make(
            $this->makeTarget([
                'status' => DeploymentTarget::STATUS_DISABLED,
            ])
        );
    }

    public function test_failed_target_is_rejected(): void
    {
        $this->expectException(RuntimeException::class);

        app(DeploymentTargetSshFactory::class)->make(
            $this->makeTarget([
                'status' => DeploymentTarget::STATUS_FAILED,
            ])
        );
    }

    public function test_missing_private_key_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        app(DeploymentTargetSshFactory::class)->make(
            $this->makeTarget(['private_key' => ''])
        );
    }
}
