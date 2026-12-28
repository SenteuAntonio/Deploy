<?php

namespace App\Services\Deployment\Ssh;

use InvalidArgumentException;
use phpseclib3\Crypt\PublicKeyLoader;
use phpseclib3\Net\SSH2;
use RuntimeException;
use Throwable;

final class SshConnection implements InventorySshClient
{
    private ?SSH2 $ssh = null;

    public function __construct(
        private readonly InventoryCommandSet $commands,
        private readonly TargetAddressPolicy $addressPolicy,
        private readonly string $host,
        private readonly int $port,
        private readonly string $username,
        private readonly string $expectedFingerprint,
        private readonly string $privateKey,
        private readonly ?string $privateKeyPassphrase = null,
        private readonly int $connectTimeout = 10,
        private readonly int $commandTimeout = 15,
        private readonly int $maximumOutputBytes = 65536,
    ) {
        $this->validateConfiguration();
    }

    public function connect(): void
    {
        if ($this->ssh !== null && $this->ssh->isConnected()) {
            return;
        }

        $addresses = $this->addressPolicy->resolve($this->host);
        $validatedAddress = $addresses[0];

        $ssh = new SSH2($validatedAddress, $this->port, $this->connectTimeout);

        try {
            $ssh->setTimeout($this->connectTimeout);

            // Verify server identity before sending authentication.
            $hostKey = $ssh->getServerPublicHostKey();

            if (! is_string($hostKey) || $hostKey === '') {
                throw new RuntimeException('Invalid SSH host key.');
            }

            $publicKey = PublicKeyLoader::loadPublicKey($hostKey);
            $actualFingerprint = $publicKey->getFingerprint('sha256');

            if (! is_string($actualFingerprint)) {
                throw new RuntimeException(
                    'Unable to calculate host fingerprint.'
                );
            }

            $expected = $this->normalizeFingerprint(
                $this->expectedFingerprint
            );

            if (! hash_equals($expected, $actualFingerprint)) {
                throw new RuntimeException('SSH host fingerprint mismatch.');
            }

            $key = PublicKeyLoader::loadPrivateKey(
                $this->privateKey,
                $this->privateKeyPassphrase ?? false
            );

            if (! $ssh->login($this->username, $key)) {
                throw new RuntimeException('SSH authentication failed.');
            }

            $ssh->setTimeout($this->commandTimeout);
            $this->ssh = $ssh;
        } catch (Throwable $exception) {
            $ssh->disconnect();

            throw new InventoryConnectionException(
                'Secure SSH connection failed.',
                0,
                $exception
            );
        }
    }

    public function execute(string $operation): InventoryCommandResult
    {
        $command = $this->commands->get($operation);

        if ($this->ssh === null || ! $this->ssh->isConnected()) {
            $this->connect();
        }

        if ($this->ssh === null || ! $this->ssh->isAuthenticated()) {
            $this->disconnect();

            throw new InventoryConnectionException('SSH session is not authenticated.');
        }

        $this->ssh->setTimeout($this->commandTimeout);
        $this->ssh->enableQuietMode();

        $output = '';
        $outputLimitReached = false;

        try {
            $result = $this->ssh->exec(
                $command,
                function (string $chunk) use (
                    &$output,
                    &$outputLimitReached
                ): bool {
                    $remaining = $this->maximumOutputBytes - strlen($output);

                    if ($remaining <= 0) {
                        $outputLimitReached = true;
                        return true;
                    }

                    if (strlen($chunk) > $remaining) {
                        $output .= substr($chunk, 0, $remaining);
                        $outputLimitReached = true;
                        return true;
                    }

                    $output .= $chunk;

                    if (strlen($output) >= $this->maximumOutputBytes) {
                        $outputLimitReached = true;
                        return true;
                    }

                    return false;
                }
            );

            if ($this->ssh->isTimeout()) {
                throw new RuntimeException(
                    'SSH inventory command timed out.'
                );
            }

            if ($result !== true) {
                throw new RuntimeException(
                    'SSH inventory command channel failed.'
                );
            }

            if ($outputLimitReached) {
                throw new RuntimeException(
                    'SSH inventory output exceeded the permitted limit.'
                );
            }

            $parsed = (new InventoryCommandOutputParser())->parse($output);

            return new InventoryCommandResult(
                operation: $operation,
                output: $parsed['output'],
                exitStatus: $parsed['exitStatus'],
            );
        } catch (Throwable $exception) {
            $this->disconnect();

            throw new InventoryConnectionException(
                'Remote inventory operation failed.',
                0,
                $exception
            );
        } finally {
            if ($this->ssh !== null && $this->ssh->isConnected()) {
                $this->ssh->disableQuietMode();
            }
        }
    }

    public function disconnect(): void
    {
        if ($this->ssh !== null) {
            $this->ssh->disconnect();
            $this->ssh = null;
        }
    }

    private function normalizeFingerprint(string $fingerprint): string
    {
        $fingerprint = trim($fingerprint);

        if (str_starts_with($fingerprint, 'SHA256:')) {
            $fingerprint = substr($fingerprint, 7);
        }

        if (! preg_match('/^[A-Za-z0-9+\/]{43}$/', $fingerprint)) {
            throw new InvalidArgumentException(
                'Invalid SHA-256 host fingerprint.'
            );
        }

        return $fingerprint;
    }

    private function validateConfiguration(): void
    {
        if ($this->host === '' || preg_match('/[\s\/\\\\]/', $this->host)) {
            throw new InvalidArgumentException('Invalid SSH host.');
        }

        if ($this->port < 1 || $this->port > 65535) {
            throw new InvalidArgumentException('Invalid SSH port.');
        }

        if (
            $this->username === ''
            || preg_match('/[\s\x00-\x1f]/', $this->username)
        ) {
            throw new InvalidArgumentException('Invalid SSH username.');
        }

        if ($this->privateKey === '') {
            throw new InvalidArgumentException('SSH private key is required.');
        }

        if (
            $this->connectTimeout < 1 || $this->connectTimeout > 30
            || $this->commandTimeout < 1 || $this->commandTimeout > 60
        ) {
            throw new InvalidArgumentException('Invalid SSH timeout.');
        }

        if (
            $this->maximumOutputBytes < 1024
            || $this->maximumOutputBytes > 262144
        ) {
            throw new InvalidArgumentException('Invalid output size limit.');
        }

        $this->normalizeFingerprint($this->expectedFingerprint);
    }

    public function __destruct()
    {
        $this->disconnect();
    }
}
