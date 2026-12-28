<?php

namespace App\Services\Deployment\Ssh;

use App\Models\DeploymentTarget;
use InvalidArgumentException;
use RuntimeException;

final class DeploymentTargetSshFactory
{
    public function __construct(
        private readonly InventoryCommandSet $commands,
        private readonly TargetAddressPolicy $addressPolicy,
    ) {}

    public function make(DeploymentTarget $target): SshConnection
    {
        if (! in_array($target->status, [
            DeploymentTarget::STATUS_PENDING,
            DeploymentTarget::STATUS_VERIFIED,
        ], true)) {
            throw new RuntimeException(
                'Deployment target is not eligible for SSH access.'
            );
        }

        $discoveredFingerprint = trim(
            (string) $target->discovered_host_fingerprint
        );

        $approvedFingerprint = trim(
            (string) $target->host_fingerprint
        );

        if (
            $target->host_fingerprint_confirmed_at === null
            || $discoveredFingerprint === ''
            || $approvedFingerprint === ''
            || ! hash_equals(
                $discoveredFingerprint,
                $approvedFingerprint
            )
        ) {
            throw new RuntimeException(
                'SSH host fingerprint has not been explicitly approved.'
            );
        }

        $host = trim((string) $target->host);
        $username = (string) $target->username;
        $privateKey = (string) $target->private_key;
        $passphrase = $target->passphrase;

        if (
            $host === ''
            || $username === ''
            || $privateKey === ''
        ) {
            throw new InvalidArgumentException(
                'Deployment target connection configuration is incomplete.'
            );
        }

        $connectTimeout = (int) config(
            'deployment.ssh.connect_timeout',
            10
        );

        $commandTimeout = (int) config(
            'deployment.ssh.command_timeout',
            15
        );

        $maximumOutputBytes = (int) config(
            'deployment.ssh.maximum_output_bytes',
            65536
        );

        return new SshConnection(
            commands: $this->commands,
            addressPolicy: $this->addressPolicy,
            host: $host,
            port: (int) $target->port,
            username: $username,
            expectedFingerprint: $approvedFingerprint,
            privateKey: $privateKey,
            privateKeyPassphrase: $passphrase,
            connectTimeout: $connectTimeout,
            commandTimeout: $commandTimeout,
            maximumOutputBytes: $maximumOutputBytes,
        );
    }
}
