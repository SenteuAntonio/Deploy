<?php

namespace App\Services\Deployment\Ssh;

use Closure;
use InvalidArgumentException;

final class TargetAddressPolicy
{
    private const BLOCKED_IPV4 = [
        '0.0.0.0/8',
        '100.64.0.0/10',
        '127.0.0.0/8',
        '169.254.0.0/16',
        '192.0.0.0/24',
        '192.0.2.0/24',
        '192.88.99.0/24',
        '198.18.0.0/15',
        '198.51.100.0/24',
        '203.0.113.0/24',
        '224.0.0.0/4',
        '240.0.0.0/4',
    ];

    public function __construct(
        private readonly array $blockedAddresses = [],
        private readonly ?Closure $resolver = null,
    ) {
    }

    public function resolve(string $host): array
    {
        $host = trim($host);

        if (
            $host === ''
            || strlen($host) > 253
            || preg_match('/[\s\/\\\\\x00-\x1f]/', $host)
        ) {
            throw new InvalidArgumentException('Invalid target hostname.');
        }

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $addresses = [$host];
        } else {
            if (! preg_match(
                '/^(?=.{1,253}$)[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*\.?$/',
                $host
            )) {
                throw new InvalidArgumentException('Invalid target hostname.');
            }

            $records = $this->resolver !== null
                ? ($this->resolver)($host)
                : dns_get_record($host, DNS_A | DNS_AAAA);

            if (! is_array($records) || $records === []) {
                throw new InvalidArgumentException('Target hostname could not be resolved.');
            }

            $addresses = [];

            foreach ($records as $record) {
                if (isset($record['ip'])) {
                    $addresses[] = $record['ip'];
                }

                if (isset($record['ipv6'])) {
                    $addresses[] = $record['ipv6'];
                }
            }
        }

        $addresses = array_values(array_unique($addresses));

        if ($addresses === []) {
            throw new InvalidArgumentException('Target hostname has no usable address.');
        }

        // Reject the entire hostname if any answer is unsafe.
        foreach ($addresses as $address) {
            $this->validateAddress($address);
        }

        return $addresses;
    }

    private function validateAddress(string $address): void
    {
        $packed = @inet_pton($address);

        if ($packed === false) {
            throw new InvalidArgumentException('Invalid resolved IP address.');
        }

        // Normalize IPv4-mapped IPv6 addresses.
        if (
            strlen($packed) === 16
            && substr($packed, 0, 12) === str_repeat("\0", 10) . "\xff\xff"
        ) {
            $packed = substr($packed, 12);
            $address = inet_ntop($packed);
        }

        foreach ($this->blockedAddresses as $blocked) {
            $blockedPacked = @inet_pton($blocked);

            if ($blockedPacked !== false && hash_equals($packed, $blockedPacked)) {
                throw new InvalidArgumentException('Target resolves to this deployment manager.');
            }
        }

        if (strlen($packed) === 4) {
            foreach (self::BLOCKED_IPV4 as $cidr) {
                if ($this->matchesCidr($packed, $cidr)) {
                    throw new InvalidArgumentException('Target address belongs to a prohibited network range.');
                }
            }

            return;
        }

        // Reject special-purpose IPv6 ranges before allowing global unicast.
        $blockedIpv6 = [
            '2001::/23',
            '2001:db8::/32',
            '2002::/16',
            '3fff::/20',
            '64:ff9b:1::/48',
        ];

        foreach ($blockedIpv6 as $cidr) {
            if ($this->matchesCidr($packed, $cidr)) {
                throw new InvalidArgumentException('Target address belongs to a prohibited IPv6 range.');
            }
        }

        // Allow global unicast and unique-local addresses only.
        if (
            ! $this->matchesCidr($packed, '2000::/3')
            && ! $this->matchesCidr($packed, 'fc00::/7')
        ) {
            throw new InvalidArgumentException('Target address belongs to a prohibited IPv6 range.');
        }
    }

    private function matchesCidr(string $packedAddress, string $cidr): bool
    {
        [$network, $prefix] = explode('/', $cidr, 2);
        $packedNetwork = inet_pton($network);

        if ($packedNetwork === false || strlen($packedAddress) !== strlen($packedNetwork)) {
            return false;
        }

        $prefix = (int) $prefix;
        $wholeBytes = intdiv($prefix, 8);
        $remainingBits = $prefix % 8;

        if (
            $wholeBytes > 0
            && substr($packedAddress, 0, $wholeBytes) !== substr($packedNetwork, 0, $wholeBytes)
        ) {
            return false;
        }

        if ($remainingBits === 0) {
            return true;
        }

        $mask = (0xff << (8 - $remainingBits)) & 0xff;

        return (ord($packedAddress[$wholeBytes]) & $mask)
            === (ord($packedNetwork[$wholeBytes]) & $mask);
    }
}
