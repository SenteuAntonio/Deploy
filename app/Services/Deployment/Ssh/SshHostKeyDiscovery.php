<?php
namespace App\Services\Deployment\Ssh;

use InvalidArgumentException;
use phpseclib3\Crypt\PublicKeyLoader;
use phpseclib3\Net\SSH2;
use RuntimeException;
use Throwable;

final class SshHostKeyDiscovery implements SshHostKeyDiscoverer
{
    public function __construct(
        private readonly TargetAddressPolicy $addressPolicy,
    ) {}

    public function discover(
        string $host,
        int $port = 22,
        int $connectTimeout = 10,
    ): string {
        if ($host === '' || $port < 1 || $port > 65535) {
            throw new InvalidArgumentException(
                'Invalid SSH host configuration.'
            );
        }

        if ($connectTimeout < 1 || $connectTimeout > 30) {
            throw new InvalidArgumentException(
                'Invalid SSH connection timeout.'
            );
        }

        $addresses = $this->addressPolicy->resolve($host);
        $ssh = new SSH2($addresses[0], $port, $connectTimeout);

        try {
            $ssh->setTimeout($connectTimeout);

            // This performs SSH key exchange only. No login or command.
            $hostKey = $ssh->getServerPublicHostKey();

            if (! is_string($hostKey) || $hostKey === '') {
                throw new RuntimeException(
                    'Unable to retrieve SSH server public key.'
                );
            }

            $publicKey = PublicKeyLoader::loadPublicKey($hostKey);
            $fingerprint = $publicKey->getFingerprint('sha256');

            if (
                ! is_string($fingerprint)
                || ! preg_match('/^[A-Za-z0-9+\/]{43}$/', $fingerprint)
            ) {
                throw new RuntimeException(
                    'Unable to calculate a valid SSH fingerprint.'
                );
            }

            return 'SHA256:' . $fingerprint;
        } catch (Throwable $exception) {
            throw new InventoryConnectionException(
                'SSH host fingerprint discovery failed.',
                0,
                $exception
            );
        } finally {
            $ssh->disconnect();
        }
    }
}
